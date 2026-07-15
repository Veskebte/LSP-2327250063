<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Form pembayaran
     */
    public function create(Application $application)
    {
        if ($application->status != 'approved') {

            return redirect()
                ->route('application.show', $application->id)
                ->with(
                    'error',
                    'Pengajuan Anda belum disetujui.'
                );
        }

        if ($application->payment) {

            return redirect()
                ->route('application.show', $application->id)
                ->with(
                    'success',
                    'Pembayaran sudah pernah dikirim.'
                );
        }

        return view(
            'payment.create',
            compact('application')
        );
    }

    /**
     * Simpan pembayaran
     */
    public function store(Request $request, Application $application)
    {
        $request->validate([

            'payment_proof' => 'required|mimes:pdf|max:1024',

        ], [

            'payment_proof.required' => 'Silakan upload bukti pembayaran.',

            'payment_proof.mimes' => 'Bukti pembayaran harus berupa file PDF.',

            'payment_proof.max' => 'Ukuran file maksimal 1 MB.',

        ]);

        $proof = $request
                    ->file('payment_proof')
                    ->store('payments', 'public');

        Payment::create([

            'application_id' => $application->id,

            'amount' => $application->scholarship->registration_fee,

            'payment_date' => now(),

            'payment_proof' => $proof,

            'status' => 'pending',

        ]);

        return redirect()
            ->route('application.show', $application->id)
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi Admin.'
            );
    }
}
