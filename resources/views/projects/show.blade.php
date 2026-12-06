@extends('layouts.app')
@section('title', $project->title)

@section('content')
    @php
        $isOwner = auth()->check() && (int) auth()->id() === (int) $project->client_id;
        $isDeveloper = auth()->check() && auth()->user()->role === 'developer';
        $acceptedBid = $bids->firstWhere('status', 'accepted');
    @endphp

    <div class="card">
        <h1>
            {{ $project->title }}
            <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status === 'open' ? 'terbuka' : 'ditutup' }}</span>
        </h1>
        <p class="muted">
            Kategori: {{ $project->category }} | Klien: {{ $project->client->name }}
            | Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}
            | Batas lelang: {{ $project->deadline->format('Y-m-d') }}
        </p>
        <p>{!! nl2br(e($project->description)) !!}</p>

        @if ($isOwner)
            <a class="btn sm" href="{{ route('projects.edit', $project) }}">Edit</a>
            <form class="inline" method="POST" action="{{ route('projects.destroy', $project) }}">
                @csrf
                @method('DELETE')
                <button class="sm danger" type="submit">Hapus</button>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Penawaran ({{ $bids->count() }})</h2>
        @if ($bids->isEmpty())
            <p>Belum ada penawaran.</p>
        @else
            <div style="overflow-x:auto">
            <table>
                <tr><th>Developer</th><th>Harga</th><th>Durasi</th><th>Proposal</th><th></th></tr>
                @foreach ($bids as $bid)
                    <tr class="{{ $bid->status === 'accepted' ? 'winner' : '' }}">
                        <td>
                            {{ $bid->developer->name }}
                            @if ($bid->status === 'accepted')
                                <span class="badge win">Pemenang</span>
                            @endif
                            @if ($bid->developer->ratings_received_count > 0)
                                <br><span class="muted">Rating {{ number_format($bid->developer->ratings_received_avg_score, 1) }}/5 ({{ $bid->developer->ratings_received_count }})</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($bid->price, 0, ',', '.') }}</td>
                        <td>{{ $bid->duration_days }} hari</td>
                        <td>{!! nl2br(e($bid->proposal)) !!}</td>
                        <td>
                            @if ($isOwner && $project->status === 'open')
                                <form method="POST" action="{{ route('bids.pick', $bid) }}">
                                    @csrf
                                    <button class="sm" type="submit">Pilih pemenang</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
            </div>
        @endif
    </div>

    @if ($isDeveloper)
        @if ($hasBid)
            <div class="card"><p class="muted">Anda sudah mengajukan penawaran pada proyek ini.</p></div>
        @elseif ($project->isOpen())
            <div class="card">
                <h2>Ajukan Penawaran</h2>
                @if ($errors->any())
                    <div class="error">
                        <ul>
                            @foreach ($errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('bids.store', $project) }}">
                    @csrf
                    <div class="row">
                        <div>
                            <label>Harga (Rp)
                                <input type="number" name="price" min="1" value="{{ old('price') }}" required>
                            </label>
                        </div>
                        <div>
                            <label>Durasi (hari)
                                <input type="number" name="duration_days" min="1" value="{{ old('duration_days') }}" required>
                            </label>
                        </div>
                    </div>
                    <label>Proposal
                        <textarea name="proposal" required>{{ old('proposal') }}</textarea>
                    </label>
                    <button type="submit">Kirim penawaran</button>
                </form>
            </div>
        @else
            <div class="card"><p class="muted">Lelang sudah ditutup; penawaran tidak dapat diajukan.</p></div>
        @endif
    @elseif (! auth()->check() && $project->isOpen())
        <div class="card"><p><a href="{{ route('login') }}">Masuk</a> sebagai developer untuk mengajukan penawaran.</p></div>
    @endif

    @if ($project->rating)
        <div class="card">
            <h2>Rating Developer</h2>
            <p><strong>{{ $project->rating->score }}/5</strong></p>
            @if ($project->rating->comment)
                <p>{!! nl2br(e($project->rating->comment)) !!}</p>
            @endif
        </div>
    @elseif ($isOwner && $project->status === 'closed' && $acceptedBid)
        <div class="card">
            <h2>Beri Rating untuk {{ $acceptedBid->developer->name }}</h2>
            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('ratings.store', $project) }}">
                @csrf
                <label>Nilai
                    <select name="score" required>
                        @foreach ([5, 4, 3, 2, 1] as $n)
                            <option value="{{ $n }}" @selected((int) old('score') === $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Komentar (opsional)
                    <textarea name="comment" rows="3">{{ old('comment') }}</textarea>
                </label>
                <button type="submit">Kirim Rating</button>
            </form>
        </div>
    @endif
@endsection
