@extends('layouts.admin')
@section('title', 'Manajemen Users')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen User</h1>
        <p class="page-subtitle">Daftar klien yang menggunakan WA Gateway</p>
    </div>
</div>

<div class="card">
    <div class="card-header" style="flex-direction:row; gap:16px;">
        <h3 class="card-title">Daftar Klien / Users</h3>
        <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:8px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="form-input" style="padding:8px 12px; width:220px;">
            <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 16px;">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm" style="padding:8px 16px;">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User / Klien</th>
                    <th>Terdaftar Sejak</th>
                    <th>Devices</th>
                    <th>Pesan Dikirim</th>
                    <th>API Keys</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="font-weight:600;color:var(--text-primary)">{{ $user->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $user->email }}</div>
                    </td>
                    <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <span class="badge badge-primary">{{ $user->devices_count }}</span>
                    </td>
                    <td>
                        <span class="badge badge-blue">{{ $user->messages_count }}</span>
                    </td>
                    <td>
                        <span class="badge badge-gray">{{ $user->api_keys_count }}</span>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex; gap:8px; justify-content:flex-end;">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-secondary">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                Detail
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('PENTING: Menghapus user ini akan menghapus SEMUA Data Device, Histori Pesan, dan API Keys milik user ini. Anda yakin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">👥</div>
                            <div class="empty-state-text">Tidak ada user ditemukan</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div style="border-top:1px solid var(--border-color)">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
