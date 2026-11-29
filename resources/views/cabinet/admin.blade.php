@extends('layouts.app')
@section('title', 'Кабінет адміністратора')

@section('content')
    <h1>Кабінет адміністратора</h1>

    <p>Записів блогу: {{ $total }}</p>
    <p>Авторів: {{ $authors }}</p>
@endsection
