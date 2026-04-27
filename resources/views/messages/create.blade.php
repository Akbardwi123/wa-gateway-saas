@extends('layouts.app')
@section('title', 'Kirim Pesan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kirim Pesan</h1>
        <p class="page-subtitle">Kirim pesan WhatsApp secara manual</p>
    </div>
    <a href="{{ route('messages.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-body">
        @if($devices->isEmpty())
        <div class="alert alert-error">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            Tidak ada device yang terhubung. <a href="{{ route('devices.create') }}" style="color:inherit;text-decoration:underline">Tambah & hubungkan device</a> terlebih dahulu.
        </div>
        @endif

        <form method="POST" action="{{ route('messages.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Device Pengirim *</label>
                <select name="device_id" class="form-select" required>
                    <option value="">Pilih device...</option>
                    @foreach($devices as $device)
                    <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                        {{ $device->name }} ({{ $device->phone_number ?? 'No number' }})
                    </option>
                    @endforeach
                </select>
                @error('device_id')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Penerima *</label>
                <input type="text" name="recipient" class="form-input" value="{{ old('recipient') }}" placeholder="628xxxxxxxxxx atau 08xxxxxxxxxx" required>
                @error('recipient')
                <div class="form-error">{{ $message }}</div>
                @enderror
                <p style="font-size:12px;color:var(--text-muted);margin-top:6px">Format: 628xxx atau 08xxx (otomatis dikonversi)</p>
            </div>

            <div class="form-group">
                <label class="form-label">Tipe Pesan</label>
                <select name="type" class="form-select">
                    <option value="text" {{ old('type') === 'text' ? 'selected' : '' }}>📝 Text</option>
                    <option value="image" {{ old('type') === 'image' ? 'selected' : '' }}>🖼️ Image</option>
                    <option value="document" {{ old('type') === 'document' ? 'selected' : '' }}>📄 Document</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Pesan *</label>
                <textarea name="message_body" class="form-textarea" placeholder="Tulis pesan Anda di sini..." required>{{ old('message_body') }}</textarea>
                @error('message_body')
                <div class="form-error">{{ $message }}</div>
                @enderror
                <p style="font-size:12px;color:var(--text-muted);margin-top:6px">Maksimal 4096 karakter</p>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('messages.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" {{ $devices->isEmpty() ? 'disabled' : '' }}>
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="22" y1="2" x2="11" y2="13" />
                        <polygon points="22 2 15 22 11 13 2 9 22 2" />
                    </svg>
                    Kirim Pesan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection