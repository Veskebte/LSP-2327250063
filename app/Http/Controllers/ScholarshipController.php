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

    public function create()
    {
        return view('scholarship.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|max:255',

            'category' => 'required',

            'description' => 'required',

            'minimum_gpa' => 'required|numeric|min:0|max:4',

            'quota' => 'required|integer|min:1',

            'registration_fee' => 'required|numeric|min:0',

            'bank_name' => 'required|max:100',

            'account_number' => 'required|max:50',

            'account_name' => 'required|max:150',

            'registration_start' => 'required|date',

            'registration_end' => 'required|date|after_or_equal:registration_start',

            'status' => 'required|in:open,closed',

        ]);

        Scholarship::create($request->all());

        return redirect()
            ->route('scholarship.index')
            ->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('scholarship.edit', compact('scholarship'));
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $request->validate([

            'title' => 'required|max:255',

            'category' => 'required',

            'description' => 'required',

            'minimum_gpa' => 'required|numeric|min:0|max:4',

            'quota' => 'required|integer|min:1',

            'registration_fee' => 'required|numeric|min:0',

            'bank_name' => 'required|max:100',

            'account_number' => 'required|max:50',

            'account_name' => 'required|max:150',

            'registration_start' => 'required|date',

            'registration_end' => 'required|date|after_or_equal:registration_start',

            'status' => 'required|in:open,closed',

        ]);

        $scholarship->update($request->all());

        return redirect()
            ->route('scholarship.index')
            ->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();

        return redirect()
            ->route('scholarship.index')
            ->with('success', 'Beasiswa berhasil dihapus.');
    }
}
