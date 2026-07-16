@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Program Beasiswa

            </h2>

            <p class="text-muted">

                Temukan berbagai program beasiswa yang tersedia dan pilih yang paling sesuai dengan kebutuhanmu.

            </p>

        </div>

        <div class="row g-4">

            @forelse($scholarships as $scholarship)
                <div class="col-lg-4 col-md-6">

                    <div class="card scholarship-card h-100">

                        @if ($scholarship->thumbnail)
                            <img src="{{ asset('storage/' . $scholarship->thumbnail) }}" class="card-img-top scholarship-image">
                        @else
                            <img src="{{ asset('images/default-scholarship.jpg') }}" class="card-img-top scholarship-image">
                        @endif

                        <div class="card-body">

                            @if ($scholarship->category == 'full-scholarship')
                                <span class="badge bg-primary mb-3">

                                    Full Scholarship

                                </span>
                            @else
                                <span class="badge bg-success mb-3">

                                    Partial Scholarship

                                </span>
                            @endif

                            <h5 class="fw-bold">

                                {{ $scholarship->title }}

                            </h5>

                            <p class="text-muted">

                                {{ \Illuminate\Support\Str::limit($scholarship->description, 100) }}

                            </p>

                            <div class="mb-3">

                                <div>

                                    <i class="fa-solid fa-graduation-cap text-primary"></i>

                                    IPK Minimal :
                                    <strong>{{ $scholarship->minimum_gpa }}</strong>

                                </div>

                                <div>

                                    <i class="fa-solid fa-users text-success"></i>

                                    Kuota :
                                    <strong>{{ $scholarship->quota }}</strong>

                                </div>

                            </div>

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

                        <div class="card-footer bg-white border-0">

                            <a href="{{ route('scholarships.show', $scholarship->id) }}" class="btn btn-primary w-100">

                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        Belum ada program beasiswa.

                    </div>

                </div>
            @endforelse

        </div>

    </div>

@endsection
