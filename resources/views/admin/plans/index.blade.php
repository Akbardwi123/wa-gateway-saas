@extends('layouts.admin')
@section('title', 'Kelola Paket')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Paket Langganan</h1>
        <p class="page-subtitle">Kelola paket-paket yang tersedia untuk klien</p>
    </div>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">+ Tambah Paket</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Harga</th>
                    <th>Batas Device</th>
                    <th>Batas Pesan/Bulan</th>
                    <th>Batas API Keys</th>
                    <th>Subscriber</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $plan)
                <tr>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $plan->name }}</td>
                    <td>{{ $plan->formattedPrice() }}</td>
                    <td>{{ \App\Models\Plan::formatLimit($plan->max_devices) }}</td>
                    <td>{{ \App\Models\Plan::formatLimit($plan->max_messages_per_month) }}</td>
                    <td>{{ \App\Models\Plan::formatLimit($plan->max_api_keys) }}</td>
                    <td><span class="badge badge-blue">{{ $plan->subscriptions()->where('status','active')->count() }}</span></td>
                    <td>
                        <span class="badge {{ $plan->is_active ? 'badge-green' : 'badge-gray' }}">
                            <span class="badge-dot"></span>
                            {{ $plan->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:8px;justify-content:flex-end">
                            <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-sm btn-secondary">Edit</a>
                            <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
