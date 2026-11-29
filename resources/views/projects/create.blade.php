@extends('layouts.app')
@section('title', 'Buat Proyek')

@section('content')
    <h1>Buat Proyek</h1>
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        @include('projects._form')
        <button type="submit">Simpan</button>
    </form>
@endsection