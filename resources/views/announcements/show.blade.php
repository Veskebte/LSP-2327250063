@extends('layouts.master')

@section('title', 'Detail Pengumuman')

@section('content')
    <div class="container py-4">
        <div class="card">
            <div class="card-body">
                <h2>
                    {{ $announcement->title }}
                </h2>
                <hr>
                <p class="text-muted">
                    {{ $announcement->published_at ? $announcement->published_at->format('d F Y H:i') : '-' }}
                </p>
                <p>
                    {!! nl2br(e($announcement->content)) !!}
                </p>
                <a href="{{ route('announcements.index') }}" class="btn btn-secondary">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

@endsection
