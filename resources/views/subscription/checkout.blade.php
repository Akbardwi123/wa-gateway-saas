@extends('layouts.app')
@section('title', 'Checkout - ' . $plan->name)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('subscription.plans') }}" style="display:inline-block;margin-bottom:8px;color:var(--text-secondary);text-decoration:none;font-size:14px;">← Kembali ke Daftar Paket</a>
        <h1 class="page-title">Pembayaran Paket {{ $plan->name }}</h1>
        <p class="page-subtitle">Selesaikan pembayaran untuk mengaktifkan paket Anda</p>
    </div>
</div>

<div class="grid-2">
    <!-- Order Summary -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Ringkasan Pesanan</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Paket</span>
                <span style="font-weight:700;color:var(--primary)">{{ $plan->name }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Durasi</span>
                <span style="font-weight:600;color:var(--text-primary)">1 Bulan</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Max Device</span>
                <span style="font-weight:600;color:var(--text-primary)">{{ \App\Models\Plan::formatLimit($plan->max_devices) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border-color)">
                <span style="color:var(--text-secondary)">Max Pesan/Bulan</span>
                <span style="font-weight:600;color:var(--text-primary)">{{ \App\Models\Plan::formatLimit($plan->max_messages_per_month) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:16px 0;font-size:18px">
                <span style="color:var(--text-primary);font-weight:600">Total Bayar</span>
                <span style="font-weight:800;color:var(--primary);font-size:24px">{{ $plan->formattedPrice() }}</span>
            </div>
        </div>
    </div>

    <!-- Xendit Payment -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">💳 Pembayaran via Xendit</h3>
        </div>
        <div class="card-body">
            <!-- Payment Methods Info -->
            <div style="background:var(--bg-dark);border:1px solid var(--border-color);border-radius:12px;padding:20px;margin-bottom:24px">
                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px">Metode Pembayaran Tersedia</div>
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px">
                    <div style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--bg-card);border-radius:8px;border:1px solid var(--border-color)">
                        <span style="font-size:20px">🏦</span>
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--text-primary)">Virtual Account</div>
                            <div style="font-size:11px;color:var(--text-muted)">BCA, BRI, BNI, Mandiri</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--bg-card);border-radius:8px;border:1px solid var(--border-color)">
                        <span style="font-size:20px">📱</span>
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--text-primary)">E-Wallet</div>
                            <div style="font-size:11px;color:var(--text-muted)">OVO, DANA, ShopeePay</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--bg-card);border-radius:8px;border:1px solid var(--border-color)">
                        <span style="font-size:20px">📷</span>
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--text-primary)">QRIS</div>
                            <div style="font-size:11px;color:var(--text-muted)">Scan & bayar</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--bg-card);border-radius:8px;border:1px solid var(--border-color)">
                        <span style="font-size:20px">🏪</span>
                        <div>
                            <div style="font-weight:600;font-size:13px;color:var(--text-primary)">Retail Outlet</div>
                            <div style="font-size:11px;color:var(--text-muted)">Alfamart, Indomaret</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How it works -->
            <div style="margin-bottom:24px">
                <div style="font-size:13px;font-weight:600;color:var(--text-primary);margin-bottom:12px">Cara Pembayaran:</div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;align-items:flex-start;gap:10px">
                        <span style="background:var(--primary);color:white;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">1</span>
                        <span style="font-size:13px;color:var(--text-secondary);line-height:24px">Klik tombol <strong>"Bayar Sekarang"</strong> di bawah</span>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:10px">
                        <span style="background:var(--primary);color:white;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">2</span>
                        <span style="font-size:13px;color:var(--text-secondary);line-height:24px">Pilih metode pembayaran yang Anda inginkan</span>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:10px">
                        <span style="background:var(--primary);color:white;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">3</span>
                        <span style="font-size:13px;color:var(--text-secondary);line-height:24px">Selesaikan pembayaran & paket langsung aktif! 🎉</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('subscription.pay', $plan) }}">
                @csrf
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:16px">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/>
                        <path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>
                    </svg>
                    Bayar Sekarang — {{ $plan->formattedPrice() }}
                </button>
            </form>

            <div style="text-align:center;margin-top:16px;font-size:12px;color:var(--text-muted)">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:middle;margin-right:4px">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Pembayaran diproses secara aman melalui <strong>Xendit</strong>. Invoice berlaku 24 jam.
            </div>
        </div>
    </div>
</div>
@endsection
