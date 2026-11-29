@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}. Role kamu: <strong>{{ auth()->user()->role }}</strong>.</p>
@endsection