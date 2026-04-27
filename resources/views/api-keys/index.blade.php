@extends('layouts.app')
@section('title', 'API Keys')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">API Keys</h1>
        <p class="page-subtitle">Kelola API key untuk mengakses REST API</p>
    </div>
    <a href="{{ route('api-keys.create') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Generate API Key
    </a>
</div>

{{-- Show newly created key --}}
@if(session('new_key'))
<div class="alert alert-info" style="flex-direction:column;align-items:flex-start;gap:12px">
    <div style="display:flex;align-items:center;gap:8px">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="16" x2="12" y2="12" />
            <line x1="12" y1="8" x2="12.01" y2="8" />
        </svg>
        <strong>API Key "{{ session('new_key_name') }}" berhasil dibuat!</strong>
    </div>
    <p style="margin:0;font-size:13px;color:var(--text-secondary)">⚠️ Simpan key ini sekarang. Key tidak akan ditampilkan lagi setelah Anda meninggalkan halaman ini.</p>
    <div class="key-display" style="width:100%">
        <span id="new-key-text">{{ session('new_key') }}</span>
        <button class="copy-btn" onclick="copyToClipboard('{{ session('new_key') }}', this)">📋 Copy</button>
    </div>
</div>
@endif

{{-- API Documentation --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">📖 API Documentation</h3>
    </div>
    <div class="card-body">
        <p style="color:var(--text-secondary);font-size:14px;margin:0 0 16px">Gunakan API key di header <code style="background:var(--bg-dark);padding:2px 8px;border-radius:4px;color:var(--primary)">X-API-Key</code> untuk mengakses endpoint berikut:</p>

        <div style="background:var(--bg-dark);border-radius:10px;padding:16px;font-family:monospace;font-size:13px;color:var(--text-secondary);overflow-x:auto">
            <div style="color:var(--text-muted);margin-bottom:8px"># Kirim Pesan Text</div>
            <div><span style="color:var(--primary)">POST</span> <span style="color:var(--info)">{{ url('/api/send-message') }}</span></div>
            <br>
            <div style="color:var(--text-muted)">Headers:</div>
            <div> X-API-Key: <span style="color:var(--warning)">YOUR_API_KEY</span></div>
            <div> Content-Type: application/json</div>
            <br>
            <div style="color:var(--text-muted)">Body:</div>
            <div style="color:var(--primary-light)">{</div>
            <div> "phone": "<span style="color:var(--warning)">628xxxxxxxxxx</span>",</div>
            <div> "message": "<span style="color:var(--warning)">Hello from API!</span>",</div>
            <div> "device_id": <span style="color:var(--warning)">1</span> <span style="color:var(--text-muted)">// opsional</span></div>
            <div style="color:var(--primary-light)">}</div>
        </div>
    </div>
</div>

{{-- API Keys List --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🔑 Daftar API Keys</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Key</th>
                    <th>Status</th>
                    <th>Terakhir Digunakan</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($apiKeys as $key)
                <tr>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $key->name }}</td>
                    <td>
                        <code style="background:var(--bg-dark);padding:4px 10px;border-radius:6px;font-size:12px;color:var(--text-muted)">{{ $key->key_prefix }}••••••••</code>
                    </td>
                    <td>
                        <span class="badge {{ $key->is_active ? 'badge-green' : 'badge-red' }}">
                            <span class="badge-dot"></span>
                            {{ $key->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $key->last_used_at ? $key->last_used_at->diffForHumans() : 'Belum pernah' }}</td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $key->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <form method="POST" action="{{ route('api-keys.toggle', $key) }}" style="margin:0">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $key->is_active ? 'btn-secondary' : 'btn-primary' }}">
                                    {{ $key->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('api-keys.destroy', $key) }}" style="margin:0" onsubmit="return confirm('Hapus API key ini? Semua request yang menggunakan key ini akan gagal.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">🔑</div>
                            <div class="empty-state-text">Belum ada API key</div>
                            <div class="empty-state-sub">Generate API key untuk mengakses REST API</div>
                            <a href="{{ route('api-keys.create') }}" class="btn btn-primary">Generate API Key</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection