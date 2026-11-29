<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Models\Movie;
use App\Models\MovieTranslation;
use App\Models\Actor;
use App\Queries\MovieFilter;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class MovieController extends Controller
{
    public function admin(Request $request, MovieFilter $filter)
    {
        $input = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'director' => ['nullable', 'string', 'max:100'],
            'actorName' => ['nullable', 'string', 'max:100'],
            'actor_id' => ['nullable', 'integer', 'exists:actors,id'],
            'sort' => ['nullable', 'in:title,-title,actors,-actors'],
        ]);

        return view('movies.admin', [
            'movies' => $filter->apply($input)->paginate(5)->withQueryString(),
            'actors' => Actor::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function index(Request $request)
    {
        $request->validate([
            'genre' => ['nullable', 'string', 'max:60'],
        ]);

        $genre = $request->query('genre');
        $listRoute = $request->route()->getName();
        $heading = match ($listRoute) {
            'movies.now-playing' => 'Зараз у кіно',
            'movies.coming-soon' => 'Скоро у прокаті',
            default => 'Фільми',
        };
        $lang = $this->language($request);
        $languages = $this->languages();
        $query = Movie::query();

        if ($listRoute !== 'movies.index') {
            $today = today();
            $operator = $listRoute === 'movies.coming-soon' ? '>' : '<=';

            $query->where(function ($query) use ($today, $operator) {
                $query->whereDate('release_date', $operator, $today->toDateString())
                    ->orWhere(function ($query) use ($today, $operator) {
                        $query->whereNull('release_date')
                            ->where('release_year', $operator, $today->year);
                    });
            });
        }

        $genres = (clone $query)->distinct()->orderBy('genre')->pluck('genre');
        $query->with(['translations' => fn ($query) => $query->where('lang', $lang)])
            ->withCount('actors')
            ->withExists(['translations as has_translation' => fn ($query) => $query->where('lang', $lang)])
            ->orderByDesc('has_translation')
            ->orderBy('title')->orderBy('id');

        if ($request->filled('genre')) {
            $query->where('genre', $genre);
        }

        $movies = $query->paginate(5)->withQueryString();
        return view('movies.index', compact(
            'movies', 'genres', 'genre', 'lang', 'languages', 'heading', 'listRoute'
        ));
    }

    public function create()
    {
        return view('movies.create', [
            'actors' => Actor::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(MovieRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $movie = new Movie(Arr::except($data, ['actors']));
            $movie->user_id = $request->user()->id;
            $movie->save();
            $movie->actors()->sync($data['actors'] ?? []);
        });

        return redirect()->route('movies.index')
            ->with('success', 'Фільм додано.');
    }

    public function show(Request $request, Movie $movie)
    {
        $movie->load('actors');
        $lang = $this->language($request);
        $translation = $movie->translations()->where('lang', $lang)->first();
        $languages = $this->languages();

        return view('movies.show', compact('movie', 'lang', 'translation', 'languages'));
    }

    private function languages()
    {
        return collect(['uk', 'en'])
            ->merge(MovieTranslation::query()->distinct()->orderBy('lang')->pluck('lang'))
            ->unique()->values();
    }

    private function language(Request $request): string
    {
        $value = $request->query('lang', 'uk');

        return is_string($value) && preg_match('/^[a-z]{2,3}$/D', $value) ? $value : 'uk';
    }

    public function edit(Movie $movie)
    {
        $movie->load('actors');

        return view('movies.edit', [
            'movie' => $movie,
            'actors' => Actor::orderBy('name')->pluck('name', 'id'),
            'selected' => $movie->actors->pluck('id')->all(),
        ]);
    }

    public function update(MovieRequest $request, Movie $movie)
    {
        $data = $request->validated();

        if (($data['release_date'] ?? null) !== $movie->release_date?->toDateString()) {
            Gate::authorize('reschedule', $movie);
        }

        $movie->update(Arr::except($data, ['actors']));
        $movie->actors()->sync($data['actors'] ?? []);

        return redirect()->route('movies.index')
            ->with('success', 'Зміни збережено.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('movies.index')
            ->with('success', 'Фільм видалено.');
    }
}
