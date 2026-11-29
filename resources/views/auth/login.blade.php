@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password
            <input type="password" name="password" required>
        </label>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Masuk</button>
    </form>
@endsection