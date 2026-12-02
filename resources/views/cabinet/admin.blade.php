@extends('layouts.app')
@section('title', 'Кабінет адміністратора')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movies.css') }}">
@endpush

@section('content')
    <div class="movie-directory">
        <h1>Кабінет адміністратора</h1>

        <p>Записів блогу: {{ $total }}</p>
        <p>Авторів: {{ $authors }}</p>
        <p>Фільмів у каталозі: {{ $movies }}</p>
        @can('viewAny', App\Models\Movie::class)
            <p class="cabinet-action">
                <a class="movie-button" href="{{ route('movies.admin') }}">Керування фільмами</a>
            </p>
        @endcan
    </div>
@endsection
