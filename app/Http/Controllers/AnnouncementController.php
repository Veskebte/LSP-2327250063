<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::latest()->get();

        $announcements = Announcement::where(
                'status',
                'published'
            )
            ->latest()
            ->take(3)
            ->get();

        return view(
            'scholarship.index',
            compact(
                'scholarships',
                'announcements'
            )
        );
    }

    public function show($id)
    {
        $announcement = Announcement::where(
                'status',
                'published'
            )
            ->findOrFail($id);

        return view(
            'announcements.show',
            compact('announcement')
        );
    }
}
