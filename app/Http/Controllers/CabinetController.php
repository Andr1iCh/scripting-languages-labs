<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Movie;
use App\Models\User;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'total' => Blog::count(),
                'authors' => User::role('author')->count(),
                'movies' => Movie::count(),
            ]);
        }

        if ($user->hasRole('film-editor')) {
            return view('cabinet.film-editor', [
                'movies' => Movie::query()
                    ->where('user_id', $user->id)
                    ->latest()
                    ->paginate(10),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'own' => Blog::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('dt_created')
                    ->get(),
            ]);
        }

        abort(403);
    }
}
