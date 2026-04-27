@extends('layouts.app')
@section('title', 'Pilih Paket')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pilih Paket</h1>
        <p class="page-subtitle">Upgrade paket Anda untuk mendapatkan fitur lebih lengkap</p>
    </div>
    <a href="{{ route('subscription.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px">
    @foreach($plans as $plan)
    <div class="card" style="position:relative;{{ $currentPlan->id === $plan->id ? 'border-color:var(--primary);box-shadow:0 0 24px rgba(37,211,102,0.15)' : '' }}">
        {{-- Current plan badge --}}
        @if($currentPlan->id === $plan->id)
        <div style="position:absolute;top:-12px;right:20px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:white;font-size:11px;font-weight:800;padding:4px 14px;border-radius:20px;letter-spacing:0.5px">PAKET ANDA</div>
        @endif

        <div class="card-body" style="text-align:center;padding:32px 24px">
            <div style="font-size:18px;font-weight:700;color:var(--text-primary);margin-bottom:4px">{{ $plan->name }}</div>
            <div style="font-size:36px;font-weight:800;color:var(--primary);margin:16px 0 4px">
                {{ $plan->formattedPrice() }}
            </div>
            @if(!$plan->isFree())
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:20px">per bulan</div>
            @else
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:20px">Selamanya gratis</div>
            @endif

            <div style="text-align:left;margin:24px 0;border-top:1px solid var(--border-color);padding-top:20px">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary);font-size:14px">Device</span>
                    <span style="font-weight:600;color:var(--text-primary);font-size:14px">{{ \App\Models\Plan::formatLimit($plan->max_devices) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary);font-size:14px">Pesan/Bulan</span>
                    <span style="font-weight:600;color:var(--text-primary);font-size:14px">{{ \App\Models\Plan::formatLimit($plan->max_messages_per_month) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;">
                    <span style="color:var(--text-secondary);font-size:14px">API Keys</span>
                    <span style="font-weight:600;color:var(--text-primary);font-size:14px">{{ \App\Models\Plan::formatLimit($plan->max_api_keys) }}</span>
                </div>
            </div>

            @if($plan->features)
            <ul style="text-align:left;list-style:none;padding:0;margin:16px 0">
                @foreach($plan->features as $feature)
                <li style="padding:6px 0;font-size:13px;color:var(--text-secondary);display:flex;align-items:center;gap:8px">
                    <span style="color:var(--primary)">✓</span> {{ $feature }}
                </li>
                @endforeach
            </ul>
            @endif

            @if($currentPlan->id === $plan->id)
                <span class="btn btn-secondary" style="width:100%;justify-content:center;cursor:default;opacity:0.6">Paket Saat Ini</span>
            @elseif($plan->isFree())
                <span class="btn btn-secondary" style="width:100%;justify-content:center;cursor:default;opacity:0.6">Paket Dasar</span>
            @else
                <a href="{{ route('subscription.checkout', $plan) }}" class="btn btn-primary" style="width:100%;justify-content:center">
                    Pilih {{ $plan->name }} →
                </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection
