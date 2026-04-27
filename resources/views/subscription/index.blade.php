@extends('layouts.app')
@section('title', 'Langganan Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Langganan Saya</h1>
        <p class="page-subtitle">Detail paket dan penggunaan bulan ini</p>
    </div>
    <a href="{{ route('subscription.plans') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </svg>
        Upgrade Paket
    </a>
</div>

{{-- Xendit redirect notification --}}
@if($paymentStatus === 'success')
<div style="background:linear-gradient(135deg,rgba(37,211,102,0.1),rgba(18,140,126,0.1));border:1px solid rgba(37,211,102,0.3);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:12px">
    <span style="font-size:24px">✅</span>
    <div>
        <div style="font-weight:700;color:var(--primary);margin-bottom:2px">Pembayaran Berhasil!</div>
        <div style="font-size:13px;color:var(--text-secondary)">Paket Anda sedang diaktifkan. Jika belum berubah, silakan refresh halaman ini dalam beberapa detik.</div>
    </div>
</div>
@elseif($paymentStatus === 'failed')
<div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:12px">
    <span style="font-size:24px">❌</span>
    <div>
        <div style="font-weight:700;color:var(--danger);margin-bottom:2px">Pembayaran Dibatalkan</div>
        <div style="font-size:13px;color:var(--text-secondary)">Pembayaran tidak diselesaikan. Anda bisa mencoba lagi melalui halaman paket.</div>
    </div>
</div>
@endif

<!-- Current Plan Card -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon green">📦</div>
        <div class="stat-value">{{ $plan->name }}</div>
        <div class="stat-label">Paket Aktif — {{ $plan->formattedPrice() }}{{ !$plan->isFree() ? ' /bulan' : '' }}</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue">📱</div>
        <div class="stat-value">{{ Auth::user()->devices()->count() }}/{{ \App\Models\Plan::formatLimit($plan->max_devices) }}</div>
        <div class="stat-label">Device Terpakai</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-icon yellow">💬</div>
        <div class="stat-value">{{ $subscription ? $subscription->messages_used : 0 }}/{{ \App\Models\Plan::formatLimit($plan->max_messages_per_month) }}</div>
        <div class="stat-label">Pesan Bulan Ini</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon red">🔑</div>
        <div class="stat-value">{{ Auth::user()->apiKeys()->count() }}/{{ \App\Models\Plan::formatLimit($plan->max_api_keys) }}</div>
        <div class="stat-label">API Keys Terpakai</div>
    </div>
</div>

<!-- Pending Payment Alert -->
@php
    $pendingPayment = $payments->firstWhere('status', 'pending');
@endphp
@if($pendingPayment && $pendingPayment->isXenditPayment())
<div class="card" style="margin-bottom:24px;border:1px solid rgba(234,179,8,0.3)">
    <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:12px">
            <span style="font-size:28px">⏳</span>
            <div>
                <div style="font-weight:700;color:var(--text-primary)">Pembayaran Menunggu</div>
                <div style="font-size:13px;color:var(--text-secondary)">
                    Paket {{ $pendingPayment->plan->name }} — {{ $pendingPayment->formattedAmount() }}
                </div>
            </div>
        </div>
        <a href="{{ $pendingPayment->xendit_invoice_url }}" target="_blank" class="btn btn-primary" style="white-space:nowrap">
            Lanjutkan Pembayaran →
        </a>
    </div>
</div>
@endif

<!-- Usage Progress -->
@if($subscription && !$plan->isUnlimitedMessages())
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">📊 Pemakaian Pesan Bulan Ini</h3>
        <span class="badge {{ $subscription->messageUsagePercentage() > 80 ? 'badge-red' : 'badge-green' }}">
            {{ $subscription->remainingMessages() }} tersisa
        </span>
    </div>
    <div class="card-body">
        <div style="background:var(--bg-dark);border-radius:10px;height:24px;overflow:hidden;border:1px solid var(--border-color)">
            @php $pct = $subscription->messageUsagePercentage(); @endphp
            <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--primary),{{ $pct > 80 ? 'var(--danger)' : 'var(--primary-light)' }});border-radius:10px;transition:width 0.5s ease;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:white;min-width:40px">
                {{ $pct }}%
            </div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:12px;color:var(--text-muted)">
            <span>{{ $subscription->messages_used }} terpakai</span>
            <span>{{ number_format($plan->max_messages_per_month) }} limit</span>
        </div>
        @if($subscription->expires_at)
        <div style="margin-top:12px;font-size:13px;color:var(--text-secondary)">
            ⏰ Paket kedaluwarsa: <strong>{{ $subscription->expires_at->format('d M Y') }}</strong>
            ({{ $subscription->expires_at->diffForHumans() }})
        </div>
        @endif
    </div>
</div>
@endif

<!-- Payment History -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">💳 Riwayat Pembayaran</h3>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Paket</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">{{ $payment->created_at->format('d M Y, H:i') }}</td>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $payment->plan->name }}</td>
                    <td>{{ $payment->formattedAmount() }}</td>
                    <td style="font-size:13px;color:var(--text-secondary)">{{ $payment->paymentMethodDisplay() }}</td>
                    <td>
                        @php
                        $sMap = [
                            'pending' => 'badge-yellow',
                            'paid' => 'badge-green',
                            'confirmed' => 'badge-green',
                            'rejected' => 'badge-red',
                            'expired' => 'badge-gray',
                        ];
                        $sLabel = [
                            'pending' => 'Menunggu',
                            'paid' => 'Berhasil',
                            'confirmed' => 'Dikonfirmasi',
                            'rejected' => 'Ditolak',
                            'expired' => 'Kedaluwarsa',
                        ];
                        @endphp
                        <span class="badge {{ $sMap[$payment->status] ?? 'badge-gray' }}">
                            <span class="badge-dot"></span>
                            {{ $sLabel[$payment->status] ?? ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>
                        @if($payment->isPending() && $payment->isXenditPayment() && $payment->xendit_invoice_url)
                            <a href="{{ $payment->xendit_invoice_url }}" target="_blank" style="color:var(--primary);font-size:13px;text-decoration:none;font-weight:600">
                                Bayar →
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">💳</div>
                            <div class="empty-state-text">Belum ada riwayat pembayaran</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
