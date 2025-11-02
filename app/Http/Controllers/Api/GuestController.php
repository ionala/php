<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class GuestController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
            'will_attend' => 'required|boolean',
            ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'message.required' => 'Pesan wajib diisi',
         ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $guest = Guest::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'will_attend' => $request->will_attend,
        ]);

        // Kirim email konfirmasi
        $this->sendConfirmationEmail($guest);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih! Data tamu berhasil disimpan.',
            'data' => $guest
        ], 201);
    }

    private function sendConfirmationEmail($guest)
    {
        try {
            Mail::send('emails.guest-confirmation', ['guest' => $guest], function ($message) use ($guest) {
                $message->to($guest->email)
                        ->subject('Konfirmasi Kehadiran - Pernikahan');
            });

            $guest->update(['email_sent' => true]);
        } catch (\Exception $e) {
            \Log::error('Email gagal dikirim: ' . $e->getMessage());
        }
    }

    
}