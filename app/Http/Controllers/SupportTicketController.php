<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupportTicketController extends Controller
{
    /**
     * Menyimpan laporan dari Traveler.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                Rule::in([
                    'Bantuan Booking',
                    'Rekomendasi Pemandu',
                    'Bantuan Refund',
                    'Pelanggaran Layanan',
                ]),
            ],

            'subject' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'required',
                'string',
                'min:10',
                'max:3000',
            ],
        ], [
            'category.required' => 'Kategori laporan wajib dipilih.',
            'subject.required' => 'Subjek laporan wajib diisi.',
            'subject.max' => 'Subjek maksimal 150 karakter.',
            'description.required' => 'Deskripsi laporan wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'description.max' => 'Deskripsi maksimal 3000 karakter.',
        ]);

        $user = $request->user();

        /*
         * Menyimpan laporan dan notifikasi
         * di dalam satu transaksi database.
         */
        $ticket = DB::transaction(function () use ($validated, $user) {

            // Membuat laporan.
            $ticket = SupportTicket::create([
                'user_id' => $user->id,
                'category' => $validated['category'],
                'subject' => $validated['subject'],
                'description' => $validated['description'],
                'status' => 'submitted',
            ]);

            // Memberikan notifikasi kepada Traveler.
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Laporan berhasil dikirim',
                'message' => 'Laporan #' . $ticket->id . ' telah diterima oleh ARAHLOCAL.',
                'type' => 'support',
                'action_url' => '/profile',
            ]);

            return $ticket;
        });

        return redirect()
            ->back()
            ->with(
                'support_ticket_success',
                'Laporan #' . $ticket->id . ' berhasil dikirim. Terima kasih.'
            );
    }
}
