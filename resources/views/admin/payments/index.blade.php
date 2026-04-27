@extends('layouts.admin')
@section('title', 'Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Pembayaran</h1>
        <p class="page-subtitle">Verifikasi pembayaran dari klien</p>
    </div>
</div>

<!-- Filter -->
<div style="display:flex;gap:8px;margin-bottom:24px">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-secondary' }}">Semua</a>
    <a href="{{ route('admin.payments.index', ['status'=>'pending']) }}" class="btn btn-sm {{ request('status')==='pending' ? 'btn-primary' : 'btn-secondary' }}">⏳ Pending</a>
    <a href="{{ route('admin.payments.index', ['status'=>'paid']) }}" class="btn btn-sm {{ request('status')==='paid' ? 'btn-primary' : 'btn-secondary' }}">💰 Paid</a>
    <a href="{{ route('admin.payments.index', ['status'=>'confirmed']) }}" class="btn btn-sm {{ request('status')==='confirmed' ? 'btn-primary' : 'btn-secondary' }}">✅ Confirmed</a>
    <a href="{{ route('admin.payments.index', ['status'=>'rejected']) }}" class="btn btn-sm {{ request('status')==='rejected' ? 'btn-primary' : 'btn-secondary' }}">❌ Rejected</a>
    <a href="{{ route('admin.payments.index', ['status'=>'expired']) }}" class="btn btn-sm {{ request('status')==='expired' ? 'btn-primary' : 'btn-secondary' }}">⏰ Expired</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Paket</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>
                        <div style="font-weight:600;color:var(--text-primary)">{{ $payment->user->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $payment->user->email }}</div>
                    </td>
                    <td><span class="badge badge-primary">{{ $payment->plan->name }}</span></td>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $payment->formattedAmount() }}</td>
                    <td style="font-size:13px;color:var(--text-secondary)">{{ $payment->paymentMethodDisplay() }}</td>
                    <td>
                        @php $sMap = ['pending'=>'badge-yellow','paid'=>'badge-green','confirmed'=>'badge-green','rejected'=>'badge-red','expired'=>'badge-gray']; @endphp
                        <span class="badge {{ $sMap[$payment->status] ?? 'badge-gray' }}">
                            <span class="badge-dot"></span>
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td style="text-align:right">
                        <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-secondary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">💳</div>
                            <div class="empty-state-text">Belum ada pembayaran</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div style="border-top:1px solid var(--border-color)">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
