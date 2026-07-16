<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::where(
            'status',
            'published'
        )
        ->latest()
        ->paginate(10);


        return view(
            'announcements.index',
            compact('announcements')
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
