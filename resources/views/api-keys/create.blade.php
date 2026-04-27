@extends('layouts.app')
@section('title', 'Generate API Key')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Generate API Key</h1>
        <p class="page-subtitle">Buat API key baru untuk mengakses REST API</p>
    </div>
    <a href="{{ route('api-keys.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form method="POST" action="{{ route('api-keys.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama API Key *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="contoh: Production, Testing, Mobile App" required autofocus>
                @error('name')
                <div class="form-error">{{ $message }}</div>
                @enderror
                <p style="font-size:12px;color:var(--text-muted);margin-top:6px">Beri nama yang mudah diidentifikasi sesuai penggunaannya</p>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('api-keys.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 11-7.778 7.778 5.5 5.5 0 017.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
                    </svg>
                    Generate Key
                </button>
            </div>
        </form>
    </div>
</div>
@endsection