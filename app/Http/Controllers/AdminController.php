<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Scholarship;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $totalScholarships = Scholarship::count();

        $totalApplications = Application::count();

        $pendingApplications = Application::where(
            'status',
            'pending'
        )->count();

        $approvedApplications = Application::where(
            'status',
            'approved'
        )->count();

        $rejectedApplications = Application::where(
            'status',
            'rejected'
        )->count();

        $pendingPayments = Payment::where(
            'status',
            'pending'
        )->count();

        $verifiedPayments = Payment::where(
            'status',
            'verified'
        )->count();

        $latestApplications = Application::with([
            'user',
            'scholarship'
        ])
        ->latest()
        ->take(5)
        ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalUsers',
                'totalScholarships',
                'totalApplications',
                'pendingApplications',
                'approvedApplications',
                'rejectedApplications',
                'pendingPayments',
                'verifiedPayments',
                'latestApplications'
            )
        );
    }
}
