<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Daftar seluruh pengajuan
     */
    public function index()
    {
        $applications = Application::with([
            'user',
            'scholarship'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.applications.index',
            compact('applications')
        );
    }

    /**
     * Detail pengajuan
     */
    public function show($id)
    {
        $application = Application::with([
            'user',
            'scholarship'
        ])->findOrFail($id);

        return view(
            'admin.applications.show',
            compact('application')
        );
    }

    /**
     * Approve
     */
    public function approve($id)
    {
        $application = Application::findOrFail($id);

        $application->update([

            'status' => 'approved',

            'rejection_reason' => null

        ]);

        return redirect()
            ->route('admin.applications.index')
            ->with(
                'success',
                'Pengajuan berhasil disetujui.'
            );
    }

    /**
     * Reject
     */
    public function reject(Request $request,$id)
    {
        $request->validate([

            'rejection_reason'=>'required'

        ]);

        $application = Application::findOrFail($id);

        $application->update([

            'status'=>'rejected',

            'rejection_reason'=>$request->rejection_reason

        ]);

        return redirect()
            ->route('admin.applications.index')
            ->with(
                'success',
                'Pengajuan berhasil ditolak.'
            );
    }
}
