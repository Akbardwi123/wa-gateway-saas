<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceController extends Controller
{
    public function __construct(
        protected WhatsAppService $waService
    ) {}

    public function index()
    {
        $devices = Auth::user()->devices()->latest()->get();
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Check subscription limit
        $user = Auth::user();
        if (!$user->canAddDevice()) {
            $plan = $user->activePlan();
            return redirect()->route('devices.index')
                ->with('error', "Batas device untuk paket {$plan->name} Anda ({$plan->max_devices} device) sudah tercapai. Silakan upgrade paket Anda.");
        }

        $device = Auth::user()->devices()->create([
            'name' => $validated['name'],
            'status' => 'disconnected',
        ]);

        return redirect()->route('devices.show', $device)
            ->with('success', 'Device berhasil ditambahkan! Silakan klik Connect untuk menghubungkan WhatsApp.');
    }

    public function show(Device $device)
    {
        $this->authorize('view', $device);
        $device->load('messages');
        return view('devices.show', compact('device'));
    }

    public function destroy(Device $device)
    {
        $this->authorize('delete', $device);

        // Stop session if active
        if ($device->status !== 'disconnected') {
            $this->waService->stopSession($device->id);
        }

        $device->delete();
        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil dihapus.');
    }

    /**
     * Connect device - initiate WhatsApp session via Baileys service
     */
    public function connect(Device $device)
    {
        $this->authorize('update', $device);

        $result = $this->waService->startSession($device->id);

        if (!empty($result['success'])) {
            $device->update(['status' => 'scanning']);
            return response()->json([
                'status' => 'scanning',
                'message' => 'Memulai koneksi WhatsApp... QR code akan muncul sebentar lagi.',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'] ?? 'Gagal memulai koneksi.',
        ], 500);
    }

    /**
     * Disconnect device
     */
    public function disconnect(Device $device)
    {
        $this->authorize('update', $device);

        $result = $this->waService->stopSession($device->id);

        $device->update([
            'status' => 'disconnected',
            'qr_code' => null,
        ]);

        return response()->json([
            'status' => 'disconnected',
            'message' => 'Device berhasil diputuskan.',
        ]);
    }

    /**
     * Get QR code for device (polling endpoint)
     */
    public function qrCode(Device $device)
    {
        $this->authorize('view', $device);

        // First check from database (updated by webhook)
        if ($device->qr_code) {
            return response()->json([
                'success' => true,
                'qr' => $device->qr_code,
                'status' => $device->status,
            ]);
        }

        // Fallback: fetch directly from Baileys service
        $result = $this->waService->getQrCode($device->id);

        return response()->json([
            'success' => !empty($result['qr']),
            'qr' => $result['qr'] ?? null,
            'status' => $device->status,
        ]);
    }

    /**
     * Get device status (polling endpoint)
     */
    public function status(Device $device)
    {
        $this->authorize('view', $device);

        return response()->json([
            'status' => $device->fresh()->status,
            'phone_number' => $device->phone_number,
        ]);
    }
}
