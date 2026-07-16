@extends('layouts.master')

@section('title',$announcement->title)

@section('content')
    <div class="container py-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-5">
                <h2 class="fw-bold">
                    {{ $announcement->title }}
                </h2>
                <p class="text-muted">
                    {{ $announcement->published_at
                        ? $announcement->published_at->format('d F Y')
                        : '-'
                    }}
                </p>
                <hr>
                    <p>
                        {!! nl2br(e($announcement->content)) !!}
                    </p>
                    <a
                        href="{{ route('admin.announcements.index') }}"
                        class="btn btn-secondary">
                        ← Kembali
                    </a>
            </div>
        </div>
    </div>
@endsection
