@extends('layouts.app')
@section('title', $project->title)

@section('content')
    @php
        $isOwner = auth()->check() && (int) auth()->id() === (int) $project->client_id;
        $acceptedBid = $isOwner ? $bids->firstWhere('status', 'accepted') : null;
    @endphp

    <h1>{{ $project->title }}</h1>
    <p>
        <strong>{{ $project->isOpen() ? 'Terbuka' : 'Ditutup' }}</strong>
        · {{ $project->category }} · oleh {{ $project->client->name }}
    </p>
    <p>Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} – Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
    <p>Batas lelang: {{ $project->deadline->format('d M Y') }}</p>

    <div class="card">{!! nl2br(e($project->description)) !!}</div>

    @if ($isOwner)
        <p><a href="{{ route('projects.edit', $project) }}">Edit</a></p>
        <form method="POST" action="{{ route('projects.destroy', $project) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    @endif

    <h2>Penawaran ({{ $project->bids_count }})</h2>

    @if ($isOwner)
        @forelse ($bids as $bid)
            <div class="card">
                <strong>{{ $bid->developer->name }}</strong>
                @if ($bid->developer->ratings_received_count > 0)
                    · Rating {{ number_format($bid->developer->ratings_received_avg_score, 1) }}/5
                    ({{ $bid->developer->ratings_received_count }})
                @endif
                · Rp {{ number_format($bid->price, 0, ',', '.') }}
                · {{ $bid->duration_days }} hari
                · <em>{{ $bid->status }}</em>
                <p>{!! nl2br(e($bid->proposal)) !!}</p>

                @if ($project->status === 'open' && $bid->status === 'pending')
                    <form method="POST" action="{{ route('bids.pick', $bid) }}">
                        @csrf
                        <button type="submit">Pilih pemenang</button>
                    </form>
                @endif
            </div>
        @empty
            <p>Belum ada penawaran.</p>
        @endforelse

    @elseif (auth()->check() && auth()->user()->role === 'developer')
        @if ($myBid)
            <div class="card">
                Penawaranmu: Rp {{ number_format($myBid->price, 0, ',', '.') }}
                · {{ $myBid->duration_days }} hari · <em>{{ $myBid->status }}</em>
                <p>{!! nl2br(e($myBid->proposal)) !!}</p>
            </div>
        @elseif ($project->isOpen())
            <h3>Ajukan Penawaran</h3>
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
                <label>Harga penawaran (Rp)
                    <input type="number" name="price" min="1" value="{{ old('price') }}" required>
                </label>
                <label>Durasi pengerjaan (hari)
                    <input type="number" name="duration_days" min="1" value="{{ old('duration_days') }}" required>
                </label>
                <label>Proposal
                    <textarea name="proposal" rows="4" required>{{ old('proposal') }}</textarea>
                </label>
                <button type="submit">Kirim Penawaran</button>
            </form>
        @else
            <p>Proyek ini sudah tidak menerima penawaran.</p>
        @endif

    @elseif (! auth()->check())
        <p><a href="{{ route('login') }}">Login</a> sebagai developer untuk mengajukan penawaran.</p>
    @endif

    @if ($project->rating)
        <h2>Rating Developer</h2>
        <div class="card">
            <strong>{{ $project->rating->score }}/5</strong>
            @if ($project->rating->comment)
                <p>{!! nl2br(e($project->rating->comment)) !!}</p>
            @endif
        </div>
    @elseif ($isOwner && $project->status === 'closed' && $acceptedBid)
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
    @endif
@endsection