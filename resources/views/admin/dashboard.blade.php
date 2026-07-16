@extends('layouts.admin')

@section('title')
    BeasiswaKu Admin
@endsection

@section('content')
    <div class="row g-4">

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2 font-weight-bold"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Total User</h6>
                        <h2 class="mb-0 font-weight-bold">{{ $totalUsers }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2 font-weight-bold"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Total Beasiswa</h6>
                        <h2 class="mb-0 font-weight-bold">{{ $totalScholarships }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-graduation-cap fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2 font-weight-bold"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Pengajuan</h6>
                        <h2 class="mb-0 font-weight-bold">{{ $totalApplications }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-2 font-weight-bold"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Pembayaran Terverifikasi</h6>
                        <h2 class="mb-0 font-weight-bold">{{ $verifiedPayments }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-money-check-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

