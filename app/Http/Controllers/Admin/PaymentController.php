<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Daftar seluruh pembayaran
     */
    public function index()
    {
        $payments = Payment::with([
            'application.user',
            'application.scholarship'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    /**
     * Detail pembayaran
     */
    public function show($id)
    {
        $payment = Payment::with([
            'application.user',
            'application.scholarship'
        ])->findOrFail($id);

        return view(
            'admin.payments.show',
            compact('payment')
        );
    }

    /**
     * Verifikasi pembayaran
     */
    public function approve($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'verified',
            'rejection_reason' => null
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Pembayaran berhasil diverifikasi.'
            );
    }

    /**
     * Tolak pembayaran
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required'
        ]);

        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Pembayaran berhasil ditolak.'
            );
    }
}
