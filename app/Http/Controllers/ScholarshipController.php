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

        $scholarships = Scholarship::latest()
            ->paginate(9);


        return view(
            'scholarship.index',
            compact('scholarships')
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
