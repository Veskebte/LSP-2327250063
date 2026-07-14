@extends('layouts.master')

@section('title','Dashboard')

@section('content')

<h2 class="mb-4">

Daftar Program Beasiswa

</h2>

<div class="row">

@forelse($scholarships as $scholarship)

<div class="col-md-4 mb-4">

<div class="card h-100 shadow">

<div class="card-body">

<h4>

{{ $scholarship->title }}

</h4>

<p>

{{ Str::limit($scholarship->description,100) }}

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

@if($scholarship->status=="open")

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

Belum ada beasiswa.

</div>

@endforelse

</div>

@endsection
