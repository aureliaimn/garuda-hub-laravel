@extends('layouts.app')
@section('title', 'Dasbor')

@section('content')
    @if (auth()->user()->role === 'client')
        <div class="card">
            <h1>Proyek Saya</h1>
            <p><a href="{{ route('projects.create') }}">Pasang proyek baru</a></p>
        </div>

        @forelse ($projects as $project)
            <div class="card">
                <h2>
                    <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                    <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
                </h2>
                <p class="muted">
                    Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}
                    | Batas: {{ $project->deadline->format('Y-m-d') }} | {{ $project->bids_count }} penawaran
                </p>
            </div>
        @empty
            <div class="card"><p>Anda belum memasang proyek.</p></div>
        @endforelse
    @else
        <div class="card"><h1>Penawaran Saya</h1></div>

        @forelse ($bids as $bid)
            <div class="card">
                <h2>
                    <a href="{{ route('projects.show', $bid->project) }}">{{ $bid->project->title }}</a>
                    <span class="badge {{ $bid->project->status === 'open' ? 'open' : 'closed' }}">{{ $bid->project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
                    @if ($bid->status === 'accepted')
                        <span class="badge open">Pemenang</span>
                    @endif
                </h2>
                <p class="muted">
                    Klien: {{ $bid->project->client->name }} | Harga: Rp {{ number_format($bid->price, 0, ',', '.') }}
                    | Durasi: {{ $bid->duration_days }} hari | Batas: {{ $bid->project->deadline->format('Y-m-d') }}
                </p>
            </div>
        @empty
            <div class="card"><p>Anda belum mengajukan penawaran.</p></div>
        @endforelse
    @endif
@endsection
