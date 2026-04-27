@extends('layouts.admin')
@section('title', 'Buat Paket Baru')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.plans.index') }}" style="display:inline-block;margin-bottom:8px;color:var(--text-secondary);text-decoration:none;font-size:14px;">← Kembali</a>
        <h1 class="page-title">Buat Paket Baru</h1>
    </div>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.plans.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="Contoh: Pro">
                @error('name') <div class="form-error">⚠ {{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Slug (URL-friendly)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="form-input" required placeholder="Contoh: pro">
                @error('slug') <div class="form-error">⚠ {{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Harga per Bulan (Rupiah)</label>
                <input type="number" name="price" value="{{ old('price', 0) }}" class="form-input" required min="0">
                @error('price') <div class="form-error">⚠ {{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Max Device (-1 = Unlimited)</label>
                <input type="number" name="max_devices" value="{{ old('max_devices', 1) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Max Pesan/Bulan (-1 = Unlimited)</label>
                <input type="number" name="max_messages_per_month" value="{{ old('max_messages_per_month', 100) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Max API Keys (-1 = Unlimited)</label>
                <input type="number" name="max_api_keys" value="{{ old('max_api_keys', 1) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-input" required min="0">
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:10px">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="accent-color:var(--primary);width:18px;height:18px">
                <label for="is_active" style="color:var(--text-secondary);font-size:14px;cursor:pointer">Aktifkan paket ini</label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Simpan Paket</button>
        </form>
    </div>
</div>
@endsection
