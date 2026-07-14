@extends('layouts.master')

@section('title', 'Detail Pengajuan')

@section('content')

<div class="container">

    <h2 class="mb-4">Detail Pengajuan Beasiswa</h2>

    {{-- Status Pengajuan --}}
    @if($application->status == 'pending')

        <div class="alert alert-warning">
            <strong>Status :</strong> Pengajuan Anda sedang diproses oleh Admin.
        </div>

    @elseif($application->status == 'approved')

        <div class="alert alert-success">
            <h5>🎉 Selamat!</h5>
            Pengajuan Anda telah <strong>DITERIMA</strong>.
            Silakan melanjutkan ke tahap pembayaran.
        </div>

    @elseif($application->status == 'rejected')

        <div class="alert alert-danger">
            <h5>Pengajuan Ditolak</h5>

            <hr>

            <strong>Alasan Penolakan :</strong>

            <p class="mb-0">
                {{ $application->rejection_reason }}
            </p>

        </div>

    @endif


    {{-- ===================== --}}
    {{-- Data Program --}}
    {{-- ===================== --}}

    <div class="card mb-4">

        <div class="card-header bg-primary text-white">

            <strong>Informasi Beasiswa</strong>

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>
                    <th width="250">Nama Program</th>
                    <td>{{ $application->scholarship->title }}</td>
                </tr>

                <tr>
                    <th>Status Pengajuan</th>

                    <td>

                        @if($application->status == 'pending')

                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>

                        @elseif($application->status == 'approved')

                            <span class="badge bg-success">
                                Diterima
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Ditolak
                            </span>

                        @endif

                    </td>

                </tr>

            </table>

        </div>

    </div>


    {{-- ===================== --}}
    {{-- Data Pendaftar --}}
    {{-- ===================== --}}

    <div class="card mb-4">

        <div class="card-header bg-success text-white">

            <strong>Data Pendaftar</strong>

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>
                    <th width="250">Nama Lengkap</th>
                    <td>{{ $application->user->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $application->user->email }}</td>
                </tr>

                <tr>
                    <th>NIM</th>
                    <td>{{ $application->nim }}</td>
                </tr>

                <tr>
                    <th>Asal Perguruan Tinggi</th>
                    <td>{{ $application->institution_name }}</td>
                </tr>

                <tr>
                    <th>Program Studi</th>
                    <td>{{ $application->study_program }}</td>
                </tr>

                <tr>
                    <th>Fakultas</th>
                    <td>{{ $application->faculty }}</td>
                </tr>

                <tr>
                    <th>Semester</th>
                    <td>{{ $application->semester }}</td>
                </tr>

                <tr>
                    <th>IPK</th>
                    <td>{{ $application->gpa }}</td>
                </tr>

            </table>

        </div>

    </div>


    {{-- ===================== --}}
    {{-- Dokumen --}}
    {{-- ===================== --}}

    <div class="card mb-4">

        <div class="card-header bg-info text-white">

            <strong>Dokumen Pengajuan</strong>

        </div>

        <div class="card-body">

            <table class="table">

                <thead>

                    <tr>

                        <th>Dokumen</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Kartu Tanda Mahasiswa (KTM)</td>

                        <td>

                            <a
                                href="{{ asset('storage/'.$application->ktm_file) }}"
                                target="_blank"
                                class="btn btn-primary btn-sm">

                                Lihat Dokumen

                            </a>

                        </td>

                    </tr>

                    <tr>

                        <td>Transkrip Nilai</td>

                        <td>

                            <a
                                href="{{ asset('storage/'.$application->transcript_file) }}"
                                target="_blank"
                                class="btn btn-primary btn-sm">

                                Lihat Dokumen

                            </a>

                        </td>

                    </tr>

                    <tr>

                        <td>Surat Keterangan Mahasiswa Aktif</td>

                        <td>

                            <a
                                href="{{ asset('storage/'.$application->active_student_letter) }}"
                                target="_blank"
                                class="btn btn-primary btn-sm">

                                Lihat Dokumen

                            </a>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    {{-- ===================== --}}
    {{-- Tombol --}}
    {{-- ===================== --}}

    <div class="d-flex gap-2">

        @if($application->status == 'approved')

            {{-- <a
                href="{{ route('payment.create', $application->id) }}"
                class="btn btn-success">

                Lanjut Pembayaran

            </a> --}}
            <button class="btn btn-success" disabled>
                Menunggu Modul Pembayaran
            </button>

        @elseif($application->status == 'rejected')

            <a
                href="{{ route('application.create', $application->scholarship_id) }}"
                class="btn btn-warning">

                Ajukan Ulang

            </a>

        @endif


        <a
            href="{{ route('application.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection
