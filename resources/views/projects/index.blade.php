@extends('layouts.app')
@section('title', 'Daftar Proyek')

@section('content')
    <h1>Daftar Proyek</h1>

    <form method="GET" action="{{ route('projects.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kategori">
        <button type="submit">Cari</button>
    </form>

    @forelse ($projects as $project)
        <div class="card">
            <h3><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
            <p>{{ $project->category }} · oleh {{ $project->client->name }} · {{ $project->bids_count }} penawaran</p>
            <p>Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} – Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
            <p>Batas: {{ $project->deadline->format('d M Y') }} · {{ $project->isOpen() ? 'Terbuka' : 'Ditutup' }}</p>
        </div>
    @empty
        <p>Belum ada proyek.</p>
    @endforelse

    {{ $projects->links('pagination::simple-default') }}
@endsection