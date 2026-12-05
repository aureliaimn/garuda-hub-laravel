@extends('layouts.app')
@section('title', 'Daftar Proyek')

@section('content')
    <h1>Daftar Proyek</h1>

    @if ($projects->isEmpty())
        <p>Belum ada proyek.</p>
    @else
        <div style="overflow-x:auto">
        <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%">
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Klien</th>
                <th>Budget</th>
                <th>Batas Lelang</th>
                <th>Penawaran</th>
                <th>Status</th>
            </tr>
            @foreach ($projects as $project)
                <tr>
                    <td><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></td>
                    <td>{{ $project->category }}</td>
                    <td>{{ $project->client->name }}</td>
                    <td>Rp {{ number_format($project->budget_min, 0, ',', '.') }} – Rp {{ number_format($project->budget_max, 0, ',', '.') }}</td>
                    <td>{{ $project->deadline->format('d M Y') }}</td>
                    <td>{{ $project->bids_count }}</td>
                    <td>{{ $project->isOpen() ? 'Terbuka' : 'Ditutup' }}</td>
                </tr>
            @endforeach
        </table>
        </div>
    @endif
@endsection