<?php

namespace App\Http\Controllers;

use App\Models\CapsuleMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BirthdayController extends Controller
{
    /**
     * Display the Chapter 20 digital time capsule page with public messages.
     */
    public function index(): View
    {
        $messages = CapsuleMessage::query()
            ->where('is_time_locked', false)
            ->latest()
            ->get();

        return view('birthday', compact('messages'));
    }

    /**
     * Store a newly submitted guestbook or time-locked capsule message.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:100'],
            'relation' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:1000'],
            'is_time_locked' => ['nullable', 'boolean'],
        ], [
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'sender_name.max' => 'Nama pengirim maksimal 100 karakter.',
            'relation.max' => 'Label relasi maksimal 50 karakter.',
            'message.required' => 'Ucapan atau pesan wajib diisi.',
            'message.max' => 'Pesan maksimal 1000 karakter.',
        ]);

        $capsuleMessage = CapsuleMessage::create([
            'sender_name' => trim($validated['sender_name']),
            'relation' => isset($validated['relation']) && trim($validated['relation']) !== ''
                ? trim($validated['relation'])
                : null,
            'message' => trim($validated['message']),
            'is_time_locked' => $request->boolean('is_time_locked'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $capsuleMessage->is_time_locked
                    ? 'Pesan kapsul waktu berhasil dikunci hingga ulang tahun ke-21!'
                    : 'Terima kasih! Ucapanmu sudah tersimpan di dinding kapsul.',
                'data' => [
                    'id' => $capsuleMessage->id,
                    'sender_name' => $capsuleMessage->sender_name,
                    'relation' => $capsuleMessage->relation,
                    'message' => $capsuleMessage->message,
                    'is_time_locked' => $capsuleMessage->is_time_locked,
                    'created_at_human' => $capsuleMessage->created_at?->diffForHumans() ?? 'Baru saja',
                ],
            ], 201);
        }

        return redirect()
            ->route('birthday.index')
            ->with('success', $capsuleMessage->is_time_locked
                ? 'Pesan kapsul waktu berhasil dikunci hingga ulang tahun ke-21!'
                : 'Terima kasih! Ucapanmu sudah tersimpan di dinding kapsul.');
    }
}
