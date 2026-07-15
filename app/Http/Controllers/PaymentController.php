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
    // public function create(Application $application)
    // {
    //     if ($application->status != 'approved') {

    //         return redirect()
    //             ->route('application.show', $application->id)
    //             ->with(
    //                 'error',
    //                 'Pengajuan Anda belum disetujui.'
    //             );
    //     }

    //     if ($application->payment) {

    //         return redirect()
    //             ->route('application.show', $application->id)
    //             ->with(
    //                 'success',
    //                 'Pembayaran sudah pernah dikirim.'
    //             );
    //     }

    //     return view(
    //         'payment.create',
    //         compact('application')
    //     );
    // }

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
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'proof_file' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $application = Application::findOrFail($applicationId);

        $proof = $request->file('proof_file')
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

                'payment_date'=>$request->payment_date,

                'amount'=>$request->amount,

                'proof_file'=>$proof,

                'status'=>'pending',

                'rejection_reason'=>null

            ]);

        }else{

            Payment::create([

                'application_id'=>$application->id,

                'payment_date'=>$request->payment_date,

                'amount'=>$request->amount,

                'proof_file'=>$proof,

                'status'=>'pending'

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
