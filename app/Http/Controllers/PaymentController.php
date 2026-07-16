<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create($applicationId)
    {
        $application = Application::with('payment')
            ->findOrFail($applicationId);

        return view(
            'payment.create',
            compact('application')
        );
    }

    /**
     * Simpan pembayaran
     */
    public function store(Request $request, $applicationId)
    {
        $request->validate([
            'payment_proof' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $application = Application::findOrFail($applicationId);

        $proof = $request->file('payment_proof')
            ->store('payments','public');

        $payment = Payment::where(
            'application_id',
            $application->id
        )->first();

        if($payment){

            if($payment->status == 'verified'){

                return back()->with(
                    'error',
                    'Pembayaran sudah diverifikasi.'
                );

            }

            if($payment->status == 'pending'){

                return back()->with(
                    'error',
                    'Pembayaran sedang diverifikasi.'
                );

            }

            $payment->update([

                'payment_date'=>now(),

                'amount'=>$application->scholarship->registration_fee,

                'payment_proof'=>$proof,

                'status'=>'pending',

                'rejection_reason'=>null

            ]);

        }else{

            Payment::create([

                'application_id' => $application->id,

                'payment_date' => now(),

                'amount' => $application->scholarship->registration_fee,

                'payment_proof' => $proof,

                'status' => 'pending',

            ]);

        }

        return redirect()
            ->route(
                'application.show',
                $application->id
            )
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim.'
            );
    }
}
