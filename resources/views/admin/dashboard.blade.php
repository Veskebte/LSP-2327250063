@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Total User</h5>

<h2>{{ $totalUsers }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Total Beasiswa</h5>

<h2>{{ $totalScholarships }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Pengajuan</h5>

<h2>{{ $totalApplications }}</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h5>Pembayaran</h5>

<h2>{{ $verifiedPayments }}</h2>

</div>

</div>

</div>

</div>

@endsection
