@extends('layouts.app')
@section('title', $device->name)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $device->name }}</h1>
        <p class="page-subtitle" id="device-phone">{{ $device->phone_number ?? 'Nomor belum terhubung' }}</p>
    </div>
    <div style="display:flex;gap:12px">
        <a href="{{ route('devices.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        @if($device->status === 'disconnected')
        <button class="btn btn-primary" id="btn-connect" onclick="connectDevice()">&#128279; Connect WhatsApp</button>
        @else
        <button class="btn btn-primary" id="btn-connect" onclick="connectDevice()" style="display:none">&#128279; Connect WhatsApp</button>
        @endif
        @if($device->status !== 'disconnected')
        <button class="btn btn-danger" id="btn-disconnect" onclick="disconnectDevice()">Disconnect</button>
        @else
        <button class="btn btn-danger" id="btn-disconnect" onclick="disconnectDevice()" style="display:none">Disconnect</button>
        @endif
    </div>
</div>

<div id="wa-device-data"
    data-device-id="{{ $device->id }}"
    data-device-status="{{ $device->status }}"
    style="display:none"></div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">&#128241; Informasi Device</h3>
            <span class="badge" id="status-badge">
                <span class="badge-dot"></span>
                <span id="status-text">{{ ucfirst($device->status) }}</span>
            </span>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:16px">
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-secondary)">Status</span>
                    <span style="color:var(--text-primary)" id="status-display">{{ ucfirst($device->status) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-secondary)">Dibuat</span>
                    <span style="color:var(--text-primary)">{{ $device->created_at->format('d M Y H:i') }}</span>
                </div>
                @if($device->last_connected_at)
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-secondary)">Terakhir Online</span>
                    <span style="color:var(--text-primary)">{{ $device->last_connected_at->diffForHumans() }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-secondary)">Total Pesan</span>
                    <span style="color:var(--text-primary);font-weight:700">{{ $device->messages->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">&#128279; QR Code</h3>
        </div>
        <div class="card-body" id="qr-area">
            @if($device->status === 'disconnected')
            <div id="qr-disconnected">
                @else
                <div id="qr-disconnected" style="display:none">
                    @endif
                    <div class="empty-state" style="padding:30px">
                        <div class="empty-state-icon">&#128247;</div>
                        <div class="empty-state-text">QR Code belum tersedia</div>
                        <div class="empty-state-sub">Klik tombol <strong>Connect WhatsApp</strong> untuk memulai koneksi</div>
                    </div>
                </div>

                @if($device->status === 'scanning')
                <div id="qr-scanning">
                    @else
                    <div id="qr-scanning" style="display:none">
                        @endif
                        <div style="text-align:center;padding:20px">
                            <div id="qr-loading" style="margin-bottom:16px">
                                <div style="font-size:32px;margin-bottom:12px">&#8987;</div>
                                <p style="color:var(--text-secondary)">Menunggu QR code dari WhatsApp...</p>
                            </div>
                            <img id="qr-image" src="" alt="QR Code" style="display:none;max-width:280px;border-radius:12px;margin:0 auto;border:4px solid white">
                            <p style="margin-top:16px;color:var(--text-secondary);font-size:14px">
                                &#128241; Buka <strong>WhatsApp</strong> di HP &rarr; <strong>Linked Devices</strong> &rarr; <strong>Link a Device</strong> &rarr; Scan QR
                            </p>
                            <p style="color:var(--text-muted);font-size:12px">QR code akan auto-refresh setiap 5 detik</p>
                        </div>
                    </div>

                    @if($device->status === 'connected')
                    <div id="qr-connected">
                        @else
                        <div id="qr-connected" style="display:none">
                            @endif
                            <div class="empty-state" style="padding:30px">
                                <div class="empty-state-icon">&#9989;</div>
                                <div class="empty-state-text" style="color:var(--primary)">Device Terhubung!</div>
                                <div class="empty-state-sub">WhatsApp aktif dan siap mengirim pesan</div>
                                <a href="{{ route('messages.create') }}" class="btn btn-primary btn-sm" style="margin-top:8px">Kirim Pesan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @push('scripts')
            <script>
                (function() {
                    var dataEl = document.getElementById('wa-device-data');
                    var DEVICE_ID = dataEl.getAttribute('data-device-id');
                    var initialStatus = dataEl.getAttribute('data-device-status');
                    var CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
                    var pollInterval = null;
                    var statusInterval = null;

                    function updateUI(status) {
                        document.getElementById('qr-disconnected').style.display = 'none';
                        document.getElementById('qr-scanning').style.display = 'none';
                        document.getElementById('qr-connected').style.display = 'none';

                        if (status === 'connected') {
                            document.getElementById('qr-connected').style.display = '';
                            document.getElementById('btn-connect').style.display = 'none';
                            document.getElementById('btn-disconnect').style.display = '';
                            stopPolling();
                        } else if (status === 'scanning' || status === 'connecting') {
                            document.getElementById('qr-scanning').style.display = '';
                            document.getElementById('btn-connect').style.display = 'none';
                            document.getElementById('btn-disconnect').style.display = '';
                            startQrPolling();
                        } else {
                            document.getElementById('qr-disconnected').style.display = '';
                            document.getElementById('btn-connect').style.display = '';
                            document.getElementById('btn-disconnect').style.display = 'none';
                            stopPolling();
                        }

                        var badge = document.getElementById('status-badge');
                        var statusText = document.getElementById('status-text');
                        var statusDisplay = document.getElementById('status-display');
                        var label = status.charAt(0).toUpperCase() + status.slice(1);
                        statusText.textContent = label;
                        statusDisplay.textContent = label;
                        badge.className = 'badge ' + (status === 'connected' ? 'badge-green' : status === 'scanning' ? 'badge-yellow' : 'badge-gray');
                    }

                    window.connectDevice = function() {
                        fetch('/devices/' + DEVICE_ID + '/connect', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': CSRF_TOKEN,
                                    'Accept': 'application/json'
                                }
                            })
                            .then(function(r) {
                                return r.json();
                            })
                            .then(function() {
                                updateUI('scanning');
                                startQrPolling();
                                startStatusPolling();
                            })
                            .catch(function(e) {
                                alert('Gagal menghubungkan device: ' + e.message);
                            });
                    };

                    window.disconnectDevice = function() {
                        if (!confirm('Putuskan koneksi device ini?')) return;
                        fetch('/devices/' + DEVICE_ID + '/disconnect', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': CSRF_TOKEN,
                                    'Accept': 'application/json'
                                }
                            })
                            .then(function(r) {
                                return r.json();
                            })
                            .then(function() {
                                updateUI('disconnected');
                            })
                            .catch(function() {
                                alert('Gagal memutuskan device');
                            });
                    };

                    function startQrPolling() {
                        if (pollInterval) return;
                        pollInterval = setInterval(fetchQrCode, 3000);
                        fetchQrCode();
                    }

                    function startStatusPolling() {
                        if (statusInterval) return;
                        statusInterval = setInterval(fetchStatus, 5000);
                    }

                    function stopPolling() {
                        if (pollInterval) {
                            clearInterval(pollInterval);
                            pollInterval = null;
                        }
                        if (statusInterval) {
                            clearInterval(statusInterval);
                            statusInterval = null;
                        }
                    }

                    function fetchQrCode() {
                        fetch('/devices/' + DEVICE_ID + '/qr-code', {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            })
                            .then(function(r) {
                                return r.json();
                            })
                            .then(function(data) {
                                if (data.status === 'connected') {
                                    updateUI('connected');
                                    return;
                                }
                                if (data.qr) {
                                    document.getElementById('qr-loading').style.display = 'none';
                                    var qrImg = document.getElementById('qr-image');
                                    qrImg.src = data.qr;
                                    qrImg.style.display = 'block';
                                }
                            })
                            .catch(function() {});
                    }

                    function fetchStatus() {
                        fetch('/devices/' + DEVICE_ID + '/status', {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            })
                            .then(function(r) {
                                return r.json();
                            })
                            .then(function(data) {
                                updateUI(data.status);
                                if (data.phone_number) {
                                    document.getElementById('device-phone').textContent = data.phone_number;
                                }
                            })
                            .catch(function() {});
                    }

                    if (initialStatus === 'scanning') {
                        startQrPolling();
                    }
                    startStatusPolling();
                })();
            </script>
            @endpush
            @endsection