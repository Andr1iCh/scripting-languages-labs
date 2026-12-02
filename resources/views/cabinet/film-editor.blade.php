@extends('layouts.app')
@section('title', 'Кабінет редактора фільмів')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movies.css') }}">
@endpush

@section('content')
    <div class="movie-directory">
        <h1>Мої фільми</h1>

        @can('create', App\Models\Movie::class)
            <p><a class="movie-button" href="{{ route('movies.create') }}">Додати фільм</a></p>
        @endcan

        <ul>
            @forelse ($movies as $movie)
                <li>
                    <a class="movie-text-link" href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a>
                    ({{ $movie->release_date?->format('d.m.Y') ?? $movie->release_year }})
                </li>
            @empty
                <li>Ви ще не додали жодного фільму.</li>
            @endforelse
        </ul>

        {{ $movies->links('movies.pagination') }}
    </div>
@endsection
