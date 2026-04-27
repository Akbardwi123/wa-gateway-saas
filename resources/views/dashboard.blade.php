@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, {{ Auth::user()->name }}! 👋</p>
    </div>
    <a href="{{ route('messages.create') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Kirim Pesan
    </a>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon green">📱</div>
        <div class="stat-value">{{ $stats['connected_devices'] }}/{{ $stats['total_devices'] }}</div>
        <div class="stat-label">Device Terhubung</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue">💬</div>
        <div class="stat-value">{{ $stats['messages_today'] }}</div>
        <div class="stat-label">Pesan Hari Ini</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-icon yellow">✅</div>
        <div class="stat-value">{{ $stats['messages_sent'] }}</div>
        <div class="stat-label">Pesan Terkirim</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon red">❌</div>
        <div class="stat-value">{{ $stats['messages_failed'] }}</div>
        <div class="stat-label">Pesan Gagal</div>
    </div>
</div>

<!-- Quick Actions & Recent Messages -->
<div class="grid-2">
    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">⚡ Quick Actions</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px">
                <a href="{{ route('devices.create') }}" class="btn btn-secondary" style="justify-content:flex-start">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="5" y="2" width="14" height="20" rx="2" />
                        <line x1="12" y1="18" x2="12" y2="18.01" />
                    </svg>
                    Tambah Device Baru
                </a>
                <a href="{{ route('api-keys.create') }}" class="btn btn-secondary" style="justify-content:flex-start">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 11-7.778 7.778 5.5 5.5 0 017.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
                    </svg>
                    Generate API Key
                </a>
                <a href="{{ route('messages.create') }}" class="btn btn-secondary" style="justify-content:flex-start">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
                    </svg>
                    Kirim Pesan Manual
                </a>
            </div>
        </div>
    </div>

    <!-- Device Status -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📱 Status Device</h3>
            <a href="{{ route('devices.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($devices as $device)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border-color)' : '' }}">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:10px;height:10px;border-radius:50%;background:{{ $device->status === 'connected' ? 'var(--primary)' : ($device->status === 'scanning' ? 'var(--warning)' : 'var(--text-muted)') }}"></div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--text-primary)">{{ $device->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $device->phone_number ?? 'Belum terhubung' }}</div>
                    </div>
                </div>
                <span class="badge {{ $device->status === 'connected' ? 'badge-green' : ($device->status === 'scanning' ? 'badge-yellow' : 'badge-gray') }}">
                    <span class="badge-dot"></span>
                    {{ ucfirst($device->status) }}
                </span>
            </div>
            @empty
            <div class="empty-state" style="padding:30px">
                <div class="empty-state-icon">📱</div>
                <div class="empty-state-text">Belum ada device</div>
                <a href="{{ route('devices.create') }}" class="btn btn-primary btn-sm">Tambah Device</a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Messages -->
<div class="card" style="margin-top:24px">
    <div class="card-header">
        <h3 class="card-title">📨 Pesan Terbaru</h3>
        <a href="{{ route('messages.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Penerima</th>
                    <th>Pesan</th>
                    <th>Device</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMessages as $msg)
                <tr>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $msg->recipient }}</td>
                    <td>{{ Str::limit($msg->message_body, 50) }}</td>
                    <td>{{ $msg->device->name ?? '-' }}</td>
                    <td>
                        @php
                        $statusMap = [
                        'pending' => 'badge-yellow',
                        'sending' => 'badge-blue',
                        'sent' => 'badge-green',
                        'delivered' => 'badge-green',
                        'failed' => 'badge-red',
                        ];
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
                    <td colspan="5">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">💬</div>
                            <div class="empty-state-text">Belum ada pesan</div>
                            <div class="empty-state-sub">Kirim pesan pertama dari dashboard atau via API</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection