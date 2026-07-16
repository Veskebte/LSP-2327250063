<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with('scholarship')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->get();

        return view(
            'application.index',
            compact('applications')
        );
    }

    public function create($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $user = auth()->user();

        return view(
            'application.create',
            compact('scholarship', 'user')
        );
    }

    public function show($id)
    {
        $application = Application::with([
            'user',
            'scholarship',
            'payment'
        ])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

        return view('application.show', compact('application'));
    }

    public function store(Request $request,$id)
    {
        $request->validate([
            'nim'=>'required',
            'institution_name' => 'required|string|max:150',
            'phone_number'=>'required',
            'study_program'=>'required',
            'faculty'=>'required',
            'semester' => 'required|integer|between:1,14',
            'gpa'=>'required|numeric',
            'ktm_file' => 'required|mimes:pdf|max:1024',
            'transcript_file' => 'required|mimes:pdf|max:1024',
            'active_student_letter' => 'required|mimes:pdf|max:1024',
        ],
        [
            'ktm_file.required' => 'Silakan unggah file KTM.',

            'ktm_file.mimes' => 'File KTM harus berformat PDF.',

            'ktm_file.max' => 'Ukuran file KTM maksimal 1 MB.',

            'transcript_file.required' => 'Silakan unggah file transkrip nilai.',

            'transcript_file.mimes' => 'File transkrip harus berformat PDF.',

            'transcript_file.max' => 'Ukuran file transkrip maksimal 1 MB.',

            'active_student_letter.required' => 'Silakan unggah surat keterangan aktif.',

            'active_student_letter.mimes' => 'Surat keterangan harus berformat PDF.',

            'active_student_letter.max' => 'Ukuran surat keterangan maksimal 1 MB.',
        ]);

        $ktm=$request->file('ktm_file')
                ->store('ktm','public');

        $transcript=$request->file('transcript_file')
                ->store('transcript','public');

        $letter=$request->file('active_student_letter')
                ->store('letters','public');

        Application::create([

            'user_id'=>Auth::id(),

            'scholarship_id'=>$id,

            'nim'=>$request->nim,
            'institution_name' => $request->institution_name,

            'phone_number'=>$request->phone_number,

            'study_program'=>$request->study_program,

            'faculty'=>$request->faculty,

            'semester'=>$request->semester,

            'gpa'=>$request->gpa,

            'ktm_file'=>$ktm,

            'transcript_file'=>$transcript,

            'active_student_letter'=>$letter,

            'status'=>'pending'

        ]);

        return redirect()
        ->route('application.index')
        ->with(
            'success',
            'Pengajuan berhasil dikirim. Anda dapat memantau status pengajuan pada halaman ini.'
        );
    }
}
