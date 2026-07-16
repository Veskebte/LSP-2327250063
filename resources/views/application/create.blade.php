@extends('layouts.master')

@section('title', 'Ajukan Beasiswa')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-primary text-white py-4">
                        <h3 class="mb-1">
                            {{ $scholarship->title }}
                        </h3>
                        <p class="mb-0">
                            Lengkapi seluruh data berikut untuk mengajukan beasiswa.
                        </p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('application.store', $scholarship->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <h5 class="fw-bold">
                                Data Mahasiswa
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        NIM
                                    </label>
                                    <input type="text" name="nim" class="form-control" value="{{ old('nim') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        No HP
                                    </label>
                                    <input type="text" name="phone_number" class="form-control"
                                        value="{{ old('phone_number') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Asal Perguruan Tinggi
                                    </label>
                                    <input type="text" name="institution_name" class="form-control"
                                        value="{{ old('institution_name') }}"
                                        placeholder="Contoh: Universitas Multi Data Palembang">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Program Studi
                                    </label>
                                    <input type="text" name="study_program" class="form-control"
                                        value="{{ old('study_program') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Fakultas
                                    </label>
                                    <input type="text" name="faculty" class="form-control" value="{{ old('faculty') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Semester
                                    </label>
                                    <select name="semester" class="form-select">
                                        <option value="">
                                            -- Pilih Semester --
                                        </option>
                                        @for ($i = 1; $i <= 14; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('semester') == $i ? 'selected' : '' }}>
                                                Semester {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        IPK
                                    </label>
                                    <input type="number" step="0.01" name="gpa" class="form-control"
                                        value="{{ old('gpa') }}">
                                </div>
                            </div>
                            <hr class="my-4">
                            <h5 class="fw-bold mb-4">
                                Upload Dokumen Persyaratan
                            </h5>
                            <div class="card border mb-3">
                                <div class="card-body">
                                    <label class="form-label">
                                        KTM Mahasiswa (PDF)
                                    </label>
                                    <input type="file" name="ktm_file" class="form-control" accept=".pdf">
                                    <small class="text-muted">
                                        Maksimal ukuran 1 MB.
                                    </small>
                                </div>
                            </div>
                            <div class="card border mb-3">
                                <div class="card-body">
                                    <label class="form-label">
                                        Transkrip Nilai (PDF)
                                    </label>
                                    <input type="file" name="transcript_file" class="form-control" accept=".pdf">
                                    <small class="text-muted">
                                        Maksimal ukuran 1 MB.
                                    </small>
                                </div>
                            </div>
                            <div class="card border mb-4">
                                <div class="card-body">
                                    <label class="form-label">
                                        Surat Keterangan Aktif (PDF)
                                    </label>
                                    <input type="file" name="active_student_letter" class="form-control" accept=".pdf">
                                    <small class="text-muted">
                                        Maksimal ukuran 1 MB.
                                    </small>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Kirim Pengajuan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
