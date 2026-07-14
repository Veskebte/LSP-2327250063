<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;

class DashboardController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::where('status', 'open')->latest()->get();

        return view('dashboard.index', compact('scholarships'));
    }
}
