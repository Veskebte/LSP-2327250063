@extends('layouts.master')

@section('title','Pengumuman')

@section('content')

<div class="container py-4">

<h2 class="mb-4">

Pengumuman

</h2>

@forelse($announcements as $announcement)

<div class="card mb-3">

<div class="card-body">

<h4>

{{ $announcement->title }}

</h4>

<p class="text-muted">

{{ $announcement->published_at
    ? $announcement->published_at->format('d F Y')
    : '-' }}

</p>

<p>

{{ \Illuminate\Support\Str::limit($announcement->content,150) }}

</p>

<a
href="{{ route('announcements.show',$announcement->id) }}"
class="btn btn-primary">

Baca Selengkapnya

</a>

</div>

</div>

@empty

<div class="alert alert-info">

Belum ada pengumuman.

</div>

@endforelse

{{ $announcements->links() }}

</div>

@endsection
