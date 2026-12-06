@extends('layouts.app')
@section('title', 'Register')

@section('content')
    <h1>Daftar</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nama
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password (min. 8 karakter, huruf dan angka)
            <input type="password" name="password" required>
        </label>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Ulangi password
            <input type="password" name="password_confirmation" required>
        </label>

        <label>Daftar sebagai
            <select name="role" required>
                <option value="client" @selected(old('role') === 'client')>Klien</option>
                <option value="developer" @selected(old('role') === 'developer')>Developer</option>
            </select>
        </label>
        @error('role') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Daftar</button>
    </form>
@endsection