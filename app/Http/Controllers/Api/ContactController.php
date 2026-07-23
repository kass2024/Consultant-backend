<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:60'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $message = ContactMessage::query()->create($data);

        $notifyTo = config('mail.from.address');
        if ($notifyTo) {
            try {
                Mail::raw(
                    "Nouveau message de {$data['name']} <{$data['email']}>\n".
                    "Téléphone: ".($data['phone'] ?? '—')."\n".
                    "Sujet: ".($data['subject'] ?? '—')."\n\n".
                    $data['message'],
                    function ($mail) use ($notifyTo, $data) {
                        $mail->to($notifyTo)
                            ->subject('Contact site — '.($data['subject'] ?: $data['name']));
                    }
                );
            } catch (\Throwable) {
                // Persist even if mail fails
            }
        }

        return response()->json([
            'ok' => true,
            'id' => $message->id,
            'message' => 'Message received',
        ], 201);
    }
}
