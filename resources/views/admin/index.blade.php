@extends('layouts.app')
@section('title', 'Admin')

@section('content')
    <div class="card"><h1>Admin</h1></div>

    <div class="card">
        <h2>Kelola User</h2>
        <div style="overflow-x:auto">
        <table>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>
                    <td>
                        @if ((int) $u->id === (int) auth()->id())
                            <span class="muted">(akun Anda)</span>
                        @else
                            <form class="inline" method="POST" action="{{ route('admin.users.role', $u) }}">
                                @csrf
                                @method('PUT')
                                <select name="role">
                                    @foreach (['client', 'developer', 'admin'] as $r)
                                        <option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>
                                    @endforeach
                                </select>
                                <button class="sm" type="submit">Ubah</button>
                            </form>
                            <form class="inline" method="POST" action="{{ route('admin.users.destroy', $u) }}">
                                @csrf
                                @method('DELETE')
                                <button class="sm sec" type="submit">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        </div>
    </div>

    <div class="card">
        <h2>Kelola Proyek</h2>
        <div style="overflow-x:auto">
        <table>
            <tr><th>ID</th><th>Judul</th><th>Klien</th><th>Status</th><th>Aksi</th></tr>
            @foreach ($projects as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><a href="{{ route('projects.show', $p) }}">{{ $p->title }}</a></td>
                    <td>{{ $p->client->name }}</td>
                    <td><span class="badge {{ $p->status === 'open' ? 'open' : 'closed' }}">{{ $p->status === 'open' ? 'terbuka' : 'ditutup' }}</span></td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('admin.projects.destroy', $p) }}">
                            @csrf
                            @method('DELETE')
                            <button class="sm sec" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        </div>
    </div>
@endsection
