@extends('layouts.admin')

@section('title','Detail Pembayaran')

@section('content')

<div class="container">

<h2>

Detail Pembayaran

</h2>

<div class="card mt-4">

<div class="card-body">

<p>

<strong>Nama</strong>

<br>

{{ $payment->application->user->name }}

</p>

<p>

<strong>Email</strong>

<br>

{{ $payment->application->user->email }}

</p>

<p>

<strong>Program Beasiswa</strong>

<br>

{{ $payment->application->scholarship->title }}

</p>

<p>

<strong>Nominal Pembayaran</strong>

<br>

Rp {{ number_format($payment->amount,0,',','.') }}

</p>

<p>

<strong>Tanggal Pembayaran</strong>

<br>

{{ $payment->payment_date }}

</p>

<p>

<strong>Status</strong>

<br>

@if($payment->status=='pending')

<span class="badge bg-warning">

Pending

</span>

@elseif($payment->status=='verified')

<span class="badge bg-success">

Verified

</span>

@else

<span class="badge bg-danger">

Rejected

</span>

@endif

</p>

<p>

<strong>Bukti Pembayaran</strong>

<br>

<a
href="{{ asset('storage/'.$payment->proof_file) }}"
target="_blank"
class="btn btn-info">

Lihat Bukti Pembayaran

</a>

</p>

@if($payment->status=='pending')

<hr>

<form
action="{{ route('admin.payments.approve',$payment->id) }}"
method="POST"
class="mb-4">

@csrf
@method('PUT')

<button
class="btn btn-success">

Verifikasi Pembayaran

</button>

</form>

<hr>

<form
action="{{ route('admin.payments.reject',$payment->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">

Alasan Penolakan

</label>

<textarea
name="rejection_reason"
class="form-control"
rows="4"
required>{{ old('rejection_reason') }}</textarea>

</div>

<button
class="btn btn-danger">

Tolak Pembayaran

</button>

</form>

@endif

@if($payment->status=='rejected')

<div class="alert alert-danger mt-4">

<strong>Alasan Penolakan</strong>

<br>

{{ $payment->rejection_reason }}

</div>

@endif

@if($payment->status=='verified')

<div class="alert alert-success mt-4">

Pembayaran telah diverifikasi.

</div>

@endif

<a
href="{{ route('admin.payments.index') }}"
class="btn btn-secondary mt-3">

Kembali

</a>

</div>

</div>

</div>

@endsection
