@extends('layouts.app')
@section('title', 'Tambah Device')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Device</h1>
        <p class="page-subtitle">Tambahkan device WhatsApp baru</p>
    </div>
    <a href="{{ route('devices.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form method="POST" action="{{ route('devices.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Device *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="contoh: CS Support, Marketing, Notifikasi" required autofocus>
                @error('name')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('devices.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Tambah Device
                </button>
            </div>
        </form>
    </div>
</div>
@endsection