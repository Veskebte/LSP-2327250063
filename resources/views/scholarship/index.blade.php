@extends('layouts.master')

@section('title','Dashboard')

@section('content')

<div class="container">

<h2 class="mb-4">

Daftar Program Beasiswa

</h2>

<div class="row">

@forelse($scholarships as $scholarship)

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<div class="card-body">

<h4>

{{ $scholarship->title }}

</h4>

<p>

{{ \Illuminate\Support\Str::limit($scholarship->description,100) }}

</p>

<p>

<strong>Kuota :</strong>

{{ $scholarship->quota }}

</p>

<p>

<strong>IPK Minimal :</strong>

{{ $scholarship->minimum_gpa }}

</p>

<p>

<strong>Status :</strong>

@if($scholarship->status=='open')

<span class="badge bg-success">

Dibuka

</span>

@else

<span class="badge bg-danger">

Ditutup

</span>

@endif

</p>

<a
href="{{ route('scholarships.show',$scholarship->id) }}"
class="btn btn-primary">

Detail

</a>

</div>

</div>

</div>

@empty

<div class="alert alert-warning">

Belum ada program beasiswa.

</div>

@endforelse

</div>

<hr class="my-5">

<h2 class="mb-4">

Pengumuman Terbaru

</h2>

@forelse($announcements as $announcement)

<div class="card mb-3 shadow-sm">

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
class="btn btn-outline-primary">

Baca Selengkapnya

</a>

</div>

</div>

@empty

<div class="alert alert-info">

Belum ada pengumuman.

</div>

@endforelse

</div>

@endsection
