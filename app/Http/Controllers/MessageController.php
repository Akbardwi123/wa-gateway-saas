<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessage;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->messages()->with('device')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('recipient', 'like', "%{$search}%")
                    ->orWhere('message_body', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(20);
        $devices = Auth::user()->devices()->get();

        return view('messages.index', compact('messages', 'devices'));
    }

    public function create()
    {
        $devices = Auth::user()->devices()->where('status', 'connected')->get();
        return view('messages.create', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'recipient' => 'required|string',
            'message_body' => 'required|string|max:4096',
            'type' => 'in:text,image,document',
        ]);

        $user = Auth::user();

        // Check subscription limit
        if (!$user->canSendMessage()) {
            $plan = $user->activePlan();
            $limit = $plan->max_messages_per_month;
            return redirect()->route('messages.index')
                ->with('error', "Kuota pesan bulanan Anda ({$limit} pesan) sudah habis. Silakan upgrade paket Anda.");
        }

        // Verify device belongs to user and is connected
        $device = $user->devices()->findOrFail($validated['device_id']);

        if ($device->status !== 'connected') {
            return redirect()->route('messages.create')
                ->with('error', 'Device belum terhubung. Silakan hubungkan device terlebih dahulu.')
                ->withInput();
        }

        $message = $user->messages()->create([
            'device_id' => $device->id,
            'recipient' => $this->normalizePhoneNumber($validated['recipient']),
            'message_body' => $validated['message_body'],
            'type' => $validated['type'] ?? 'text',
            'status' => 'pending',
        ]);

        // Increment usage counter
        if ($user->activeSubscription) {
            $user->activeSubscription->incrementMessageUsage();
        }

        // Dispatch queue job to send via Baileys
        SendWhatsAppMessage::dispatch($message);

        return redirect()->route('messages.index')
            ->with('success', 'Pesan sedang dikirim!');
    }

    /**
     * Poll for message status updates (AJAX endpoint)
     */
    public function pollStatuses(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([]);
        }

        $messages = Auth::user()->messages()
            ->whereIn('id', $ids)
            ->get(['id', 'status']);

        $statuses = [];
        foreach ($messages as $msg) {
            $statuses[$msg->id] = $msg->status;
        }

        return response()->json($statuses);
    }

    private function normalizePhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
