@extends('layouts.admin')

@section('title','Detail Beasiswa')

@section('content')

<div class="container">

<div class="card">

<div class="card-header">

<h3>{{ $scholarship->title }}</h3>

</div>

<div class="card-body">

<p>

<strong>Kategori</strong>

<br>

{{ $scholarship->category }}

</p>

<p>

<strong>Deskripsi</strong>

<br>

{{ $scholarship->description }}

</p>

<p>

<strong>Minimum IPK</strong>

<br>

{{ $scholarship->minimum_gpa }}

</p>

<p>

<strong>Kuota</strong>

<br>

{{ $scholarship->quota }}

</p>

<p>

<strong>Biaya Pendaftaran</strong>

<br>

Rp {{ number_format($scholarship->registration_fee,0,',','.') }}

</p>

<p>

<strong>Bank</strong>

<br>

{{ $scholarship->bank_name }}

</p>

<p>

<strong>No Rekening</strong>

<br>

{{ $scholarship->account_number }}

</p>

<p>

<strong>Atas Nama</strong>

<br>

{{ $scholarship->account_name }}

</p>

<p>

<strong>Pendaftaran</strong>

<br>

{{ $scholarship->registration_start }}

s/d

{{ $scholarship->registration_end }}

</p>

<p>

<strong>Status</strong>

<br>

@if($scholarship->status=='open')

<span class="badge bg-success">

Open

</span>

@else

<span class="badge bg-danger">

Closed

</span>

@endif

</p>

<a
href="{{ route('admin.scholarships.edit',$scholarship->id) }}"
class="btn btn-warning">

Edit

</a>

<a
href="{{ route('admin.scholarships.index') }}"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

@endsection
