@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Messages</h1>
        <p class="page-subtitle">Riwayat pesan yang telah dikirim</p>
    </div>
    <a href="{{ route('messages.create') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Kirim Pesan
    </a>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-body" style="padding:16px 24px">
        <form method="GET" action="{{ route('messages.index') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
            <div style="flex:1;min-width:200px">
                <label class="form-label">Cari</label>
                <input type="text" name="search" class="form-input" value="{{ request('search') }}" placeholder="Cari nomor atau isi pesan...">
            </div>
            <div style="min-width:150px">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                    <option value="played" {{ request('status') === 'played' ? 'selected' : '' }}>Played</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div style="min-width:150px">
                <label class="form-label">Device</label>
                <select name="device_id" class="form-select">
                    <option value="">Semua Device</option>
                    @foreach($devices as $device)
                    <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">🔍 Filter</button>
            @if(request()->hasAny(['search', 'status', 'device_id']))
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">✕ Reset</a>
            @endif
        </form>
    </div>
</div>

{{-- Messages Table --}}
<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Penerima</th>
                    <th>Pesan</th>
                    <th>Tipe</th>
                    <th>Device</th>
                    <th>Sumber</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr>
                    <td style="font-weight:600;color:var(--text-primary)">{{ $msg->recipient }}</td>
                    <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $msg->message_body }}</td>
                    <td>
                        <span class="badge badge-blue">{{ ucfirst($msg->type) }}</span>
                    </td>
                    <td>{{ $msg->device->name ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $msg->api_key_id ? 'badge-blue' : 'badge-gray' }}">
                            {{ $msg->api_key_id ? 'API' : 'Dashboard' }}
                        </span>
                    </td>
                    <td id="message-status-td-{{ $msg->id }}">
                        @php
                        $statusMap = [
                        'pending' => 'badge-yellow',
                        'sending' => 'badge-blue',
                        'sent' => 'badge-green',
                        'delivered' => 'badge-green',
                        'read' => 'badge-blue',
                        'failed' => 'badge-red',
                        ];
                        @endphp
                        <span id="message-status-badge-{{ $msg->id }}" class="badge {{ $statusMap[$msg->status] ?? 'badge-gray' }}">
                            <span class="badge-dot"></span>
                            <span id="message-status-text-{{ $msg->id }}">{{ ucfirst($msg->status) }}</span>
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px;white-space:nowrap">{{ $msg->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state" style="padding:40px">
                            <div class="empty-state-icon">💬</div>
                            <div class="empty-state-text">Belum ada pesan</div>
                            <div class="empty-state-sub">Kirim pesan pertama dari dashboard atau via API</div>
                            <a href="{{ route('messages.create') }}" class="btn btn-primary">Kirim Pesan</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($messages->hasPages())
    <div class="pagination">
        {{ $messages->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusMap = {
            'pending': 'badge-yellow',
            'sending': 'badge-blue',
            'sent': 'badge-green',
            'delivered': 'badge-green',
            'read': 'badge-blue',
            'played': 'badge-blue',
            'failed': 'badge-red',
        };

        // Final statuses that don't need further polling
        const finalStatuses = ['delivered', 'read', 'played', 'failed'];

        function updateStatusUI(messageId, newStatus) {
            const tdElement = document.getElementById(`message-status-td-${messageId}`);
            const badgeElement = document.getElementById(`message-status-badge-${messageId}`);
            const textElement = document.getElementById(`message-status-text-${messageId}`);

            if (!tdElement || !badgeElement || !textElement) return;

            const currentStatus = textElement.textContent.trim().toLowerCase();
            if (currentStatus === newStatus) return; // No change

            // Update text
            textElement.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

            // Update badge color
            badgeElement.className = 'badge ' + (statusMap[newStatus] || 'badge-gray');

            // Flash highlight effect
            tdElement.style.transition = 'background-color 0.5s';
            tdElement.style.backgroundColor = 'rgba(37, 211, 102, 0.2)';
            setTimeout(() => { tdElement.style.backgroundColor = 'transparent'; }, 1000);
        }

        // --- Echo (WebSocket) listener ---
        if (typeof window.Echo !== 'undefined') {
            const userId = '{{ auth()->id() }}';
            window.Echo.private(`user.${userId}`)
                .listen('.message.status.updated', (event) => {
                    updateStatusUI(event.messageId, event.status);
                });
        }

        // --- Polling fallback (works even without Echo/Reverb) ---
        function getTrackableIds() {
            const ids = [];
            document.querySelectorAll('[id^="message-status-text-"]').forEach(el => {
                const status = el.textContent.trim().toLowerCase();
                if (!finalStatuses.includes(status)) {
                    const id = el.id.replace('message-status-text-', '');
                    ids.push(id);
                }
            });
            return ids;
        }

        let pollInterval = null;

        function pollStatuses() {
            const ids = getTrackableIds();
            if (ids.length === 0) {
                // All messages are in final state, stop polling
                if (pollInterval) { clearInterval(pollInterval); pollInterval = null; }
                return;
            }

            fetch('{{ route("messages.poll-statuses") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ ids: ids }),
            })
            .then(res => res.json())
            .then(data => {
                for (const [id, status] of Object.entries(data)) {
                    updateStatusUI(id, status);
                }
            })
            .catch(err => console.warn('Polling error:', err));
        }

        // Start polling every 5 seconds if there are trackable messages
        if (getTrackableIds().length > 0) {
            pollInterval = setInterval(pollStatuses, 5000);
            // Also poll immediately on load once
            setTimeout(pollStatuses, 1000);
        }
    });
</script>
@endpush