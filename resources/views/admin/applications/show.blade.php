@extends('layouts.admin')

@section('title','Detail Pengajuan')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('admin.applications.index') }}" class="btn btn-light border rounded-3 px-3 shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-graduation-cap text-primary me-2"></i> Data Akademik & Profil</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Nama Lengkap</label>
                            <div class="p-3 bg-light rounded-3 fw-bold text-dark">{{ $application->user->name }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Alamat Email</label>
                            <div class="p-3 bg-light rounded-3 text-secondary text-truncate" title="{{ $application->user->email }}">{{ $application->user->email }}</div>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Program Beasiswa Diikuti</label>
                            <div class="p-3 bg-primary-subtle text-primary rounded-3 fw-bold">{{ $application->scholarship->title }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">NIM / Nomor Induk Mahasiswa</label>
                            <div class="p-3 bg-light rounded-3 text-dark fw-medium">{{ $application->nim }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Nama Institusi / Kampus</label>
                            <div class="p-3 bg-light rounded-3 text-dark">{{ $application->institution_name }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Fakultas</label>
                            <div class="p-3 bg-light rounded-3 text-dark">{{ $application->faculty }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Program Studi</label>
                            <div class="p-3 bg-light rounded-3 text-dark">{{ $application->study_program }}</div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Semester</label>
                            <div class="p-3 bg-light rounded-3 text-dark fw-bold">Semester {{ $application->semester }}</div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">IPK Terakhir</label>
                            <div class="p-3 bg-success-subtle text-success rounded-3 fw-bold fs-5 py-2 text-center">{{ $application->gpa }}</div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">No. Handphone</label>
                            <div class="p-3 bg-light rounded-3 text-dark">{{ $application->phone_number }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-folder-open text-warning me-2"></i> Dokumen Lampiran Berkas</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-12 col-sm-4">
                            <a href="{{ asset('storage/'.$application->ktm_file) }}" target="_blank" class="btn btn-outline-dark p-3 w-100 rounded-3 text-start d-flex align-items-center gap-3">
                                <i class="fa-solid fa-id-card text-danger fs-3"></i>
                                <div>
                                    <div class="fw-bold small text-dark">File KTM</div>
                                    <span class="text-muted" style="font-size: 0.75rem;">Buka PDF/Gambar</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-4">
                            <a href="{{ asset('storage/'.$application->transcript_file) }}" target="_blank" class="btn btn-outline-dark p-3 w-100 rounded-3 text-start d-flex align-items-center gap-3">
                                <i class="fa-solid fa-file-invoice text-primary fs-3"></i>
                                <div>
                                    <div class="fw-bold small text-dark">Transkrip Nilai</div>
                                    <span class="text-muted" style="font-size: 0.75rem;">Buka PDF/Gambar</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-4">
                            <a href="{{ asset('storage/'.$application->active_student_letter) }}" target="_blank" class="btn btn-outline-dark p-3 w-100 rounded-3 text-start d-flex align-items-center gap-3">
                                <i class="fa-solid fa-file-signature text-success fs-3"></i>
                                <div>
                                    <div class="fw-bold small text-dark">Surat Aktif</div>
                                    <span class="text-muted" style="font-size: 0.75rem;">Buka PDF/Gambar</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-gavel text-secondary me-2"></i> Panel Keputusan</h5>
                </div>
                <div class="card-body px-4 pb-4">

                    @if($application->status == 'pending')
                        <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST" class="mb-4">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-lg fs-6 w-100 rounded-3 shadow-sm py-2.5">
                                <i class="fa-solid fa-circle-check me-2"></i> Setujui Pengajuan
                            </button>
                        </form>

                        <div class="border-top my-3 pt-3 text-center text-muted small fw-semibold text-uppercase">Atau Tolak Berkas</div>

                        <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-semibold">Alasan Penolakan Berkas</label>
                                <textarea name="rejection_reason" class="form-control border rounded-3 fs-6" rows="4" placeholder="Tulis alasan spesifik mengapa berkas ditolak agar pendaftar paham..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 rounded-3 py-2">
                                <i class="fa-solid fa-circle-xmark me-2"></i> Tolak Pengajuan
                            </button>
                        </form>

                    @elseif($application->status == 'approved')
                        <div class="alert alert-success border-0 p-4 text-center rounded-3 mb-0 shadow-sm">
                            <i class="fa-solid fa-circle-check fs-1 d-block mb-3 text-success"></i>
                            <h6 class="fw-bold text-dark">Pengajuan Disetujui</h6>
                            <span class="small text-secondary">Berkas pendaftar telah divalidasi lolos ke tahap berikutnya.</span>
                        </div>

                    @else
                        <div class="alert alert-danger border-0 p-4 rounded-3 mb-0 shadow-sm">
                            <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                                <i class="fa-solid fa-circle-xmark fs-4"></i>
                                <h6 class="fw-bold mb-0">Pengajuan Ditolak</h6>
                            </div>
                            <div class="bg-white bg-opacity-75 p-3 rounded-2 text-dark border small mt-2">
                                {{ $application->rejection_reason }}
                            </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
