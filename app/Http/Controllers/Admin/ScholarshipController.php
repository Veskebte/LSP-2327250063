<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'category' => 'required|in:full-scholarship,partial-scholarship',

            'description' => 'required',

            'minimum_gpa' => 'required|numeric|min:0|max:4',

            'quota' => 'required|integer|min:1',

            'registration_fee' => 'required|numeric|min:0',

            'bank_name' => 'nullable|max:100',

            'account_number' => 'nullable|max:50',

            'account_name' => 'nullable|max:150',

            'registration_start' => 'required|date',

            'registration_end' => 'required|date|after_or_equal:registration_start',

            'status' => 'required|in:open,closed',

        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {

            $thumbnail = $request
                ->file('thumbnail')
                ->store('scholarships', 'public');

        }

        Scholarship::create([

            'title' => $request->title,

            'thumbnail' => $thumbnail,

            'category' => $request->category,

            'description' => $request->description,

            'minimum_gpa' => $request->minimum_gpa,

            'quota' => $request->quota,

            'registration_fee' => $request->registration_fee,

            'bank_name' => $request->bank_name,

            'account_number' => $request->account_number,

            'account_name' => $request->account_name,

            'registration_start' => $request->registration_start,

            'registration_end' => $request->registration_end,

            'status' => $request->status,

        ]);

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

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'category' => 'required|in:full-scholarship,partial-scholarship',

            'description' => 'required',

            'minimum_gpa' => 'required|numeric|min:0|max:4',

            'quota' => 'required|integer|min:1',

            'registration_fee' => 'required|numeric|min:0',

            'bank_name' => 'nullable|max:100',

            'account_number' => 'nullable|max:50',

            'account_name' => 'nullable|max:150',

            'registration_start' => 'required|date',

            'registration_end' => 'required|date|after_or_equal:registration_start',

            'status' => 'required|in:open,closed',

        ]);

        if ($request->hasFile('thumbnail')) {

            if ($scholarship->thumbnail) {

                Storage::disk('public')
                    ->delete($scholarship->thumbnail);

            }

            $scholarship->thumbnail = $request
                ->file('thumbnail')
                ->store('scholarships', 'public');

        }

        $scholarship->title = $request->title;

        $scholarship->category = $request->category;

        $scholarship->description = $request->description;

        $scholarship->minimum_gpa = $request->minimum_gpa;

        $scholarship->quota = $request->quota;

        $scholarship->registration_fee = $request->registration_fee;

        $scholarship->bank_name = $request->bank_name;

        $scholarship->account_number = $request->account_number;

        $scholarship->account_name = $request->account_name;

        $scholarship->registration_start = $request->registration_start;

        $scholarship->registration_end = $request->registration_end;

        $scholarship->status = $request->status;

        $scholarship->save();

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
        $scholarship = Scholarship::findOrFail($id);

        if ($scholarship->thumbnail) {

            Storage::disk('public')
                ->delete($scholarship->thumbnail);

        }

        $scholarship->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with(
                'success',
                'Beasiswa berhasil dihapus.'
            );
    }
}
