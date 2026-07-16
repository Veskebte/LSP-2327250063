@extends('layouts.master')

@section('title', $scholarship->title)

@section('content')

    <div class="container py-5">

        <div class="card shadow-lg border-0">

            {{-- Thumbnail --}}
            @if ($scholarship->thumbnail)
                <img src="{{ asset('storage/' . $scholarship->thumbnail) }}" class="scholarship-banner">
            @else
                <img src="{{ asset('images/default-scholarship.jpg') }}" class="scholarship-banner">
            @endif

            <div class="card-body p-5">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                    <div>

                        @if ($scholarship->category == 'full-scholarship')
                            <span class="badge bg-primary">

                                Full Scholarship

                            </span>
                        @else
                            <span class="badge bg-success">

                                Partial Scholarship

                            </span>
                        @endif

                    </div>

                    <div>

                        @if ($scholarship->status == 'open')
                            <span class="badge bg-success">

                                Pendaftaran Dibuka

                            </span>
                        @else
                            <span class="badge bg-danger">

                                Pendaftaran Ditutup

                            </span>
                        @endif

                    </div>

                </div>

                <h2 class="fw-bold mb-4">

                    {{ $scholarship->title }}

                </h2>

                <p class="text-muted">

                    {!! nl2br(e($scholarship->description)) !!}

                </p>

                <hr class="my-4">

                <div class="row text-center">

                    <div class="col-md-3 mb-4">

                        <div class="info-box">

                            <h3>

                                {{ $scholarship->minimum_gpa }}

                            </h3>

                            <span>IPK Minimum</span>

                        </div>

                    </div>

                    <div class="col-md-3 mb-4">

                        <div class="info-box">

                            <h3>

                                {{ $scholarship->quota }}

                            </h3>

                            <span>Kuota</span>

                        </div>

                    </div>

                    <div class="col-md-3 mb-4">

                        <div class="info-box">

                            <h3>

                                Rp {{ number_format($scholarship->registration_fee, 0, ',', '.') }}

                            </h3>

                            <span>Biaya</span>

                        </div>

                    </div>

                    <div class="col-md-3 mb-4">

                        <div class="info-box">

                            <h5>

                                {{ \Carbon\Carbon::parse($scholarship->registration_start)->format('d M Y') }}

                                <br>

                                -

                                <br>

                                {{ \Carbon\Carbon::parse($scholarship->registration_end)->format('d M Y') }}

                            </h5>

                            <span>Periode</span>

                        </div>

                    </div>

                </div>

                <hr>

                <h4 class="fw-bold">

                    Informasi Pembayaran

                </h4>

                <table class="table">

                    <tr>

                        <th width="220">

                            Nama Bank

                        </th>

                        <td>

                            {{ $scholarship->bank_name }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Nomor Rekening

                        </th>

                        <td>

                            {{ $scholarship->account_number }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Atas Nama

                        </th>

                        <td>

                            {{ $scholarship->account_name }}

                        </td>

                    </tr>

                </table>

                <div class="text-center mt-5">

                    @auth

                        @if ($scholarship->status == 'open')
                            <a href="{{ route('application.create', $scholarship->id) }}" class="btn btn-primary">

                                Daftar Sekarang

                            </a>
                        @else
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">

                            Masuk untuk Mendaftar

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </div>

@endsection
