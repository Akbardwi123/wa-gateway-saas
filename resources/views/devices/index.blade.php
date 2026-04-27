@extends('layouts.app')
@section('title', 'Devices')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Devices</h1>
        <p class="page-subtitle">Kelola device WhatsApp yang terhubung</p>
    </div>
    <a href="{{ route('devices.create') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Tambah Device
    </a>
</div>

@forelse($devices as $device)
<div class="card" style="margin-bottom:16px">
    <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div style="display:flex;align-items:center;gap:16px">
            <div style="width:50px;height:50px;border-radius:14px;background:{{ $device->status === 'connected' ? 'rgba(37,211,102,0.12)' : 'rgba(107,114,128,0.12)' }};display:flex;align-items:center;justify-content:center;font-size:24px">
                📱
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;color:var(--text-primary)">{{ $device->name }}</div>
                <div style="font-size:13px;color:var(--text-muted);margin-top:2px">
                    {{ $device->phone_number ?? 'Nomor belum terhubung' }}
                    @if($device->last_connected_at)
                    · Terakhir online {{ $device->last_connected_at->diffForHumans() }}
                    @endif
                </div>
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:12px">
            <span class="badge {{ $device->status === 'connected' ? 'badge-green' : ($device->status === 'scanning' ? 'badge-yellow' : 'badge-gray') }}">
                <span class="badge-dot"></span>
                {{ ucfirst($device->status) }}
            </span>

            <a href="{{ route('devices.show', $device) }}" class="btn btn-sm btn-secondary">Detail</a>

            @if($device->status === 'disconnected')
            <button class="btn btn-sm btn-primary" onclick="connectDevice({{ $device->id }})">Connect</button>
            @else
            <button class="btn btn-sm btn-danger" onclick="disconnectDevice({{ $device->id }})">Disconnect</button>
            @endif

            <form method="POST" action="{{ route('devices.destroy', $device) }}" style="margin:0" onsubmit="return confirm('Hapus device ini?')">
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
    </div>
</div>
@empty
<div class="card">
    <div class="empty-state">
        <div class="empty-state-icon">📱</div>
        <div class="empty-state-text">Belum ada device</div>
        <div class="empty-state-sub">Tambahkan device pertama untuk mulai mengirim pesan WhatsApp</div>
        <a href="{{ route('devices.create') }}" class="btn btn-primary">Tambah Device Pertama</a>
    </div>
</div>
@endforelse

@push('scripts')
<script>
    function connectDevice(id) {
        fetch(`/devices/${id}/connect`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                location.reload();
            })
            .catch(e => alert('Gagal menghubungkan device'));
    }

    function disconnectDevice(id) {
        if (!confirm('Putuskan koneksi device ini?')) return;
        fetch(`/devices/${id}/disconnect`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                location.reload();
            })
            .catch(e => alert('Gagal memutuskan device'));
    }
</script>
@endpush
@endsection