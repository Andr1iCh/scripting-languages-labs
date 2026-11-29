@extends('layouts.app')
@section('title', 'Мої записи')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movies.css') }}">
@endpush

@section('content')
    <div class="movie-directory">
        <h1>Мої записи</h1>

        @forelse ($own as $blog)
            <p>
                <a class="movie-text-link" href="{{ route('blog.show', $blog) }}">
                    {{ $blog->title }}
                </a>
            </p>
        @empty
            <p>Ви ще не створили жодного запису.</p>
        @endforelse
    </div>
@endsection
