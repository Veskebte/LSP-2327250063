<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    /**
     * Daftar Beasiswa
     */
    public function index()
    {
        $scholarships = Scholarship::latest()->paginate(10);

        return view(
            'admin.scholarships.index',
            compact('scholarships')
        );
    }

    /**
     * Form Tambah
     */
    public function create()
    {
        return view(
            'admin.scholarships.create'
        );
    }

    /**
     * Simpan
     */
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
            ->route('admin.scholarships.index')
            ->with(
                'success',
                'Beasiswa berhasil ditambahkan.'
            );
    }

    /**
     * Detail
     */
    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view(
            'admin.scholarships.show',
            compact('scholarship')
        );
    }

    /**
     * Form Edit
     */
    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view(
            'admin.scholarships.edit',
            compact('scholarship')
        );
    }

    /**
     * Update
     */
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
            ->route('admin.scholarships.index')
            ->with(
                'success',
                'Beasiswa berhasil diperbarui.'
            );
    }

    /**
     * Hapus
     */
    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with(
                'success',
                'Beasiswa berhasil dihapus.'
            );
    }
}
