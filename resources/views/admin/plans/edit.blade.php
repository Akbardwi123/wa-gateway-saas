@extends('layouts.admin')
@section('title', 'Edit Paket - ' . $plan->name)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.plans.index') }}" style="display:inline-block;margin-bottom:8px;color:var(--text-secondary);text-decoration:none;font-size:14px;">← Kembali</a>
        <h1 class="page-title">Edit Paket: {{ $plan->name }}</h1>
    </div>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.plans.update', $plan) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="form-input" required>
                @error('name') <div class="form-error">⚠ {{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $plan->slug) }}" class="form-input" required>
                @error('slug') <div class="form-error">⚠ {{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Harga per Bulan (Rupiah)</label>
                <input type="number" name="price" value="{{ old('price', $plan->price) }}" class="form-input" required min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Max Device (-1 = Unlimited)</label>
                <input type="number" name="max_devices" value="{{ old('max_devices', $plan->max_devices) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Max Pesan/Bulan (-1 = Unlimited)</label>
                <input type="number" name="max_messages_per_month" value="{{ old('max_messages_per_month', $plan->max_messages_per_month) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Max API Keys (-1 = Unlimited)</label>
                <input type="number" name="max_api_keys" value="{{ old('max_api_keys', $plan->max_api_keys) }}" class="form-input" required min="-1">
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $plan->sort_order) }}" class="form-input" required min="0">
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:10px">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $plan->is_active) ? 'checked' : '' }} style="accent-color:var(--primary);width:18px;height:18px">
                <label for="is_active" style="color:var(--text-secondary);font-size:14px;cursor:pointer">Aktifkan paket ini</label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
