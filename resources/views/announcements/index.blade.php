@extends('layouts.master')

@section('title', 'Pengumuman')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">
                Semua Pengumuman
            </h2>
            <p class="text-muted">
                Informasi terbaru mengenai program BeasiswaKu.
            </p>
        </div>

        <div class="row">
            @forelse($announcements as $announcement)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-sm h-100 border-0 rounded-4">
                        <div class="card-body">
                            <span class="badge bg-warning text-dark">
                                Pengumuman
                            </span>
                            <h5 class="fw-bold mt-3">
                                {{ $announcement->title }}
                            </h5>
                            <p class="text-muted small">
                                {{ $announcement->published_at ? $announcement->published_at->format('d F Y') : '-' }}
                            </p>
                            <p>
                                {{ Str::limit($announcement->content, 120) }}
                            </p>
                            <a href="{{ route('announcements.show', $announcement->id) }}" class="btn btn-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada pengumuman.
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">
            {{ $announcements->links() }}
        </div>
    </div>
@endsection
