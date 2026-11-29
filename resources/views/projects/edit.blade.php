@extends('layouts.app')
@section('title', 'Edit Proyek')

@section('content')
    <h1>Edit Proyek</h1>
    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')
        @include('projects._form', ['project' => $project])
        <button type="submit">Perbarui</button>
    </form>
@endsection