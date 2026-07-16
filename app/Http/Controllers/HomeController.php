<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::latest()
            ->take(3)
            ->get();

        $announcements = Announcement::where(
                'status',
                'published'
            )
            ->latest()
            ->take(3)
            ->get();

        return view(
            'home.index',
            compact(
                'scholarships',
                'announcements'
            )
        );
    }
}
