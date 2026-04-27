@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Sistem Overview</h1>
        <p class="page-subtitle">Platform Status & Metrik Keseluruhan (Admin)</p>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-icon primary">👥</div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue">📱</div>
        <div class="stat-value">{{ $stats['connected_devices'] }}/{{ $stats['total_devices'] }}</div>
        <div class="stat-label">Device Terhubung</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green">💬</div>
        <div class="stat-value">{{ $stats['messages_sent'] }}</div>
        <div class="stat-label">Pesan Berhasil Terkirim</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon red">⚠️</div>
        <div class="stat-value">{{ $stats['messages_failed'] }}</div>
        <div class="stat-label">Pesan Gagal</div>
    </div>
</div>

<div class="grid-2">
    <!-- Pendaftar Baru -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                👥 Pengguna Baru Mendaftar
            </h3>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Kelola User</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Terdaftar</th>
                        <th>Device/Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:var(--text-primary)">{{ $user->name }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $user->email }}</div>
                        </td>
                        <td>{{ $user->created_at->diffForHumans() }}</td>
                        <td>
                            <div style="display:flex;gap:4px">
                                <span class="badge badge-primary">{{ $user->devices_count }} Dev</span>
                                <span class="badge badge-blue">{{ $user->messages_count }} Msg</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada pengguna terdaftar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sistem Info & Summary -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">⚙️ Aktivitas Platform</h3>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
            <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Pesan dikirim hari ini</span>
                <span class="badge badge-green">{{ $stats['messages_today'] }} Pesan</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Pesan dalam antrean (Pending)</span>
                <span class="badge badge-yellow">{{ $stats['messages_pending'] }} Pesan</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Total Keseluruhan Pesan</span>
                <span class="badge badge-gray">{{ number_format($stats['messages_total']) }} Pesan</span>
            </div>
            <div style="display:flex;justify-content:space-between;">
                <span style="color:var(--text-secondary)">API Keys yang Aktif</span>
                <span class="badge badge-blue">{{ $stats['active_api_keys'] }} Keys</span>
            </div>
        </div>
    </div>
</div>

<!-- Semua Pesan Terakhir -->
<div class="card" style="margin-top:24px">
    <div class="card-header">
        <h3 class="card-title">📡 Log Pesan Global Terakhir</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pengirim (User)</th>
                    <th>Penerima</th>
                    <th>Tujuan</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMessages as $msg)
                <tr>
                    <td>
                        <div style="font-weight:600;color:var(--text-primary)">{{ $msg->user->name ?? 'Unknown' }}</div>
                    </td>
                    <td>
                        <span class="badge badge-gray">{{ $msg->device->name ?? '-' }}</span>
                    </td>
                    <td style="font-weight:500;">{{ $msg->recipient }}</td>
                    <td>{{ Str::limit($msg->message_body, 40) }}</td>
                    <td>
                        @php
                        $statusMap = ['pending'=>'badge-yellow', 'sending'=>'badge-blue', 'sent'=>'badge-green', 'delivered'=>'badge-green', 'failed'=>'badge-red'];
                        @endphp
                        <span class="badge {{ $statusMap[$msg->status] ?? 'badge-gray' }}">
                            <span class="badge-dot"></span>
                            {{ ucfirst($msg->status) }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $msg->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">💬</div>
                            <div class="empty-state-text">Sistem belum mengirimkan pesan apapun</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
