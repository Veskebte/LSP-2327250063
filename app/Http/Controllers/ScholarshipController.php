<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    /**
     * Menampilkan seluruh beasiswa.
     */
    public function index()
    {
        $scholarships = Scholarship::latest()->get();

        return view('scholarship.index', compact('scholarships'));
    }

    /**
     * Menampilkan detail beasiswa.
     */
    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('scholarship.show', compact('scholarship'));
    }
}
