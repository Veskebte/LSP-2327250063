<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Announcement;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    /**
     * Menampilkan daftar beasiswa
     */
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

        if (auth()->check() && auth()->user()->role == 'admin') {

            return view(
                'admin.scholarships.index',
                compact('scholarships')
            );
        }

        return view(
            'scholarship.index',
            compact(
                'scholarships',
                'announcements'
            )
        );
    }

    /**
     * Detail beasiswa
     */
    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view(
            'scholarship.show',
            compact('scholarship')
        );
    }
}
