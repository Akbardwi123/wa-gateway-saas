@extends('layouts.admin')
@section('title', 'Detail User - ' . $user->name)

@section('content')
<div class="page-header" style="margin-bottom:20px;">
    <div>
        <a href="{{ route('admin.users.index') }}" style="display:inline-block;margin-bottom:8px;color:var(--text-secondary);text-decoration:none;font-size:14px;">
            ← Kembali ke Daftar User
        </a>
        <h1 class="page-title">Detail Klien: {{ $user->name }}</h1>
        <p class="page-subtitle">{{ $user->email }}</p>
    </div>
    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('PENTING: Menghapus user ini akan menghapus SEMUA Data Device, Histori Pesan, dan API Keys miliknya. Anda yakin?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus Permanen Akun Ini</button>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-value">{{ $user->devices_count }}</div>
        <div class="stat-label">Total Device</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-value">{{ $user->messages_count }}</div>
        <div class="stat-label">Total Pesan Dikirim</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-value">{{ $user->api_keys_count }}</div>
        <div class="stat-label">API Keys Dibuat</div>
    </div>
    <div class="stat-card green">
        <div class="stat-value">{{ $user->created_at->format('d M Y') }}</div>
        <div class="stat-label">Tanggal Bergabung</div>
    </div>
</div>

<div class="grid-2">
    <!-- Devices -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📱 Device Milik User</h3>
        </div>
        <div class="card-body">
            @forelse($devices as $device)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border-color)' : '' }}">
                <div>
                    <div style="font-size:14px;font-weight:600;color:var(--text-primary)">{{ $device->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $device->phone_number ?? '-' }}</div>
                </div>
                <span class="badge {{ $device->status === 'connected' ? 'badge-green' : ($device->status === 'scanning' ? 'badge-yellow' : 'badge-gray') }}">
                    <span class="badge-dot"></span>
                    {{ ucfirst($device->status) }}
                </span>
            </div>
            @empty
            <div class="empty-state" style="padding:20px">User ini belum mendaftarkan device.</div>
            @endforelse
        </div>
    </div>

    <!-- API Keys -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">🔑 API Keys Aktif</h3>
        </div>
        <div class="card-body">
            @forelse($apiKeys as $key)
            <div style="padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border-color)' : '' }}">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="font-size:14px;font-weight:600;color:var(--text-primary)">{{ $key->name }}</div>
                    <span class="badge {{ $key->is_active ? 'badge-blue' : 'badge-gray' }}">{{ $key->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <div style="font-size:12px;font-family:monospace;color:var(--primary);margin-top:6px;background:var(--bg-dark);padding:4px 8px;border-radius:4px;display:inline-block;">
                    {{ $key->key_prefix }}************************
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:20px">User ini tidak memiliki API Key.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- 20 Pesan Terakhir -->
<div class="card" style="margin-top:24px">
    <div class="card-header">
        <h3 class="card-title">📨 20 Pesan Terakhir User</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Device Pengirim</th>
                    <th>Tujuan</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMessages as $msg)
                <tr>
                    <td>{{ $msg->device->name ?? '-' }}</td>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $msg->recipient }}</td>
                    <td>{{ Str::limit($msg->message_body, 50) }}</td>
                    <td>
                        @php
                        $statusMap = ['pending'=>'badge-yellow', 'sending'=>'badge-blue', 'sent'=>'badge-green', 'delivered'=>'badge-green', 'failed'=>'badge-red'];
                        @endphp
                        <span class="badge {{ $statusMap[$msg->status] ?? 'badge-gray' }}">
                            {{ ucfirst($msg->status) }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $msg->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state" style="padding:30px">
                            <div class="empty-state-text">Belum ada riwayat pesan dari user ini</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
