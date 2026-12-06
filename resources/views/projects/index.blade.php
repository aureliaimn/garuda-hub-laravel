@extends('layouts.app')
@section('title', 'Proyek')

@section('content')
    <div class="card">
        <h1>Daftar Proyek</h1>
        <form class="search" method="GET" action="{{ route('projects.index') }}">
            <input name="q" maxlength="100" placeholder="Cari judul atau kategori..." value="{{ $q }}">
            <button type="submit">Cari</button>
        </form>
        @if ($q !== '')
            <p class="muted">Hasil pencarian untuk: <b>{{ $q }}</b> ({{ $projects->count() }} proyek)</p>
        @endif
    </div>

    @forelse ($projects as $project)
        <div class="card">
            <h2>
                <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
            </h2>
            <p class="muted">
                Kategori: {{ $project->category }} | Klien: {{ $project->client->name }}
                | Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}
                | Batas: {{ $project->deadline->format('Y-m-d') }} | {{ $project->bids_count }} penawaran
            </p>
            <p>{{ \Illuminate\Support\Str::limit($project->description, 160) }}</p>
        </div>
    @empty
        <div class="card"><p>Belum ada proyek yang cocok.</p></div>
    @endforelse
@endsection
