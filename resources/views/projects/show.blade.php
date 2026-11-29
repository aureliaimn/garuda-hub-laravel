@extends('layouts.app')
@section('title', $project->title)

@section('content')
    <h1>{{ $project->title }}</h1>
    <p>
        <strong>{{ $project->isOpen() ? 'Terbuka' : 'Ditutup' }}</strong>
        · {{ $project->category }} · oleh {{ $project->client->name }}
    </p>
    <p>Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} – Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
    <p>Batas lelang: {{ $project->deadline->format('d M Y') }} · {{ $project->bids_count }} penawaran</p>

    <div class="card">{!! nl2br(e($project->description)) !!}</div>

    @auth
        @if (auth()->id() == $project->client_id)
            <p>
                <a href="{{ route('projects.edit', $project) }}">Edit</a>
            </p>
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                  onsubmit="return confirm('Hapus proyek ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        @endif
    @endauth
@endsection