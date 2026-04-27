@extends('layouts.admin')
@section('title', 'Detail Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.payments.index') }}" style="display:inline-block;margin-bottom:8px;color:var(--text-secondary);text-decoration:none;font-size:14px;">← Kembali</a>
        <h1 class="page-title">Detail Pembayaran #{{ $payment->id }}</h1>
        <p class="page-subtitle">Dari {{ $payment->user->name }} — {{ $payment->created_at->format('d M Y H:i') }}</p>
    </div>
</div>

<div class="grid-2">
    <!-- Payment Info -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Informasi Pembayaran</h3>
            @php
            $sMap = [
                'pending' => 'badge-yellow',
                'paid' => 'badge-green',
                'confirmed' => 'badge-green',
                'rejected' => 'badge-red',
                'expired' => 'badge-gray',
            ];
            @endphp
            <span class="badge {{ $sMap[$payment->status] ?? 'badge-gray' }}">
                <span class="badge-dot"></span>
                {{ ucfirst($payment->status) }}
            </span>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary)">Klien</span>
                    <span style="font-weight:600;color:var(--text-primary)">{{ $payment->user->name }} ({{ $payment->user->email }})</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary)">Paket</span>
                    <span class="badge badge-primary">{{ $payment->plan->name }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary)">Nominal</span>
                    <span style="font-weight:800;font-size:18px;color:var(--primary)">{{ $payment->formattedAmount() }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary)">Metode</span>
                    <span style="font-weight:600;color:var(--text-primary)">{{ $payment->paymentMethodDisplay() }}</span>
                </div>
                @if($payment->paid_at)
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary)">Dibayar</span>
                    <span style="color:var(--text-muted);font-size:13px">{{ $payment->paid_at->format('d M Y H:i') }}</span>
                </div>
                @endif
                @if($payment->admin_note)
                <div style="padding-bottom:12px;border-bottom:1px solid var(--border-color)">
                    <span style="color:var(--text-secondary);display:block;margin-bottom:4px">Catatan Admin</span>
                    <span style="color:var(--text-primary)">{{ $payment->admin_note }}</span>
                </div>
                @endif
                @if($payment->confirmed_at)
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-secondary)">Diproses</span>
                    <span style="color:var(--text-muted);font-size:13px">{{ $payment->confirmed_at->format('d M Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Xendit Info + Actions -->
    <div>
        {{-- Xendit Details --}}
        @if($payment->isXenditPayment())
        <div class="card" style="margin-bottom:24px">
            <div class="card-header">
                <h3 class="card-title">🔗 Detail Xendit</h3>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:10px">
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
                        <span style="color:var(--text-secondary);font-size:13px">Invoice ID</span>
                        <span style="font-weight:600;color:var(--text-primary);font-size:12px;font-family:monospace">{{ $payment->xendit_invoice_id }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
                        <span style="color:var(--text-secondary);font-size:13px">External ID</span>
                        <span style="font-weight:600;color:var(--text-primary);font-size:12px;font-family:monospace">{{ $payment->xendit_external_id }}</span>
                    </div>
                    @if($payment->xendit_payment_method)
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
                        <span style="color:var(--text-secondary);font-size:13px">Payment Method</span>
                        <span style="font-weight:600;color:var(--text-primary)">{{ $payment->xendit_payment_method }}</span>
                    </div>
                    @endif
                    @if($payment->xendit_payment_channel)
                    <div style="display:flex;justify-content:space-between">
                        <span style="color:var(--text-secondary);font-size:13px">Payment Channel</span>
                        <span style="font-weight:600;color:var(--text-primary)">{{ $payment->xendit_payment_channel }}</span>
                    </div>
                    @endif
                </div>

                @if($payment->xendit_invoice_url && $payment->isPending())
                <div style="margin-top:16px">
                    <a href="{{ $payment->xendit_invoice_url }}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;color:var(--primary);font-size:13px;text-decoration:none;font-weight:600">
                        Lihat Invoice Xendit
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Proof Image (legacy) --}}
        @if($payment->proof_image)
        <div class="card" style="margin-bottom:24px">
            <div class="card-header">
                <h3 class="card-title">🖼️ Bukti Transfer</h3>
            </div>
            <div class="card-body" style="text-align:center">
                <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti Transfer" style="max-width:100%;border-radius:12px;border:1px solid var(--border-color)">
            </div>
        </div>
        @endif

        {{-- Paid badge --}}
        @if($payment->isPaid())
        <div class="card" style="margin-bottom:24px">
            <div class="card-body" style="text-align:center;padding:30px">
                <div style="font-size:48px;margin-bottom:8px">✅</div>
                <div style="font-weight:700;color:var(--primary);font-size:18px;margin-bottom:4px">Pembayaran Berhasil</div>
                <div style="font-size:13px;color:var(--text-secondary)">
                    Diverifikasi otomatis oleh Xendit
                    @if($payment->paid_at)
                        pada {{ $payment->paid_at->format('d M Y H:i') }}
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Admin Actions (only for pending payments) --}}
        @if($payment->isPending())
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">⚡ Aksi Manual</h3>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:16px">
                <div style="background:rgba(234,179,8,0.08);border:1px solid rgba(234,179,8,0.2);border-radius:8px;padding:12px;font-size:12px;color:var(--text-secondary)">
                    ⚠️ Pembayaran via Xendit biasanya diproses otomatis. Gunakan aksi manual hanya jika diperlukan.
                </div>
                <!-- Confirm -->
                <form method="POST" action="{{ route('admin.payments.confirm', $payment) }}" onsubmit="return confirm('Konfirmasi pembayaran ini? Paket user akan langsung aktif.')">
                    @csrf
                    <div class="form-group" style="margin-bottom:12px">
                        <label class="form-label">Catatan (opsional)</label>
                        <input type="text" name="admin_note" class="form-input" placeholder="Contoh: Pembayaran terverifikasi">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;background:linear-gradient(135deg,#25D366,#128C7E)">
                        ✅ Konfirmasi & Aktifkan Paket
                    </button>
                </form>

                <div style="border-top:1px solid var(--border-color);padding-top:16px">
                    <!-- Reject -->
                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" onsubmit="return confirm('Tolak pembayaran ini?')">
                        @csrf
                        <div class="form-group" style="margin-bottom:12px">
                            <label class="form-label">Alasan Penolakan (wajib)</label>
                            <input type="text" name="admin_note" class="form-input" required placeholder="Contoh: Nominal tidak sesuai">
                            @error('admin_note') <div class="form-error">⚠ {{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center">
                            ❌ Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
