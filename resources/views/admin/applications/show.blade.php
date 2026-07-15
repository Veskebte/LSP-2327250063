@extends('layouts.admin')

@section('title','Detail Pengajuan')

@section('content')

<div class="container">

<h2 class="mb-4">

Detail Pengajuan

</h2>

<div class="card">

<div class="card-body">

<p>
<strong>Nama</strong><br>
{{ $application->user->name }}
</p>

<p>
<strong>Email</strong><br>
{{ $application->user->email }}
</p>

<p>
<strong>Program Beasiswa</strong><br>
{{ $application->scholarship->title }}
</p>

<p>
<strong>NIM</strong><br>
{{ $application->nim }}
</p>

<p>
<strong>Institusi</strong><br>
{{ $application->institution_name }}
</p>

<p>
<strong>No HP</strong><br>
{{ $application->phone_number }}
</p>

<p>
<strong>Program Studi</strong><br>
{{ $application->study_program }}
</p>

<p>
<strong>Fakultas</strong><br>
{{ $application->faculty }}
</p>

<p>
<strong>Semester</strong><br>
{{ $application->semester }}
</p>

<p>
<strong>IPK</strong><br>
{{ $application->gpa }}
</p>

<hr>

<h5>Dokumen</h5>

<p>

<a
href="{{ asset('storage/'.$application->ktm_file) }}"
target="_blank">

Lihat KTM

</a>

</p>

<p>

<a
href="{{ asset('storage/'.$application->transcript_file) }}"
target="_blank">

Lihat Transkrip

</a>

</p>

<p>

<a
href="{{ asset('storage/'.$application->active_student_letter) }}"
target="_blank">

Lihat Surat Aktif

</a>

</p>

<hr>

@if($application->status=='pending')

<form
action="{{ route('admin.applications.approve',$application->id) }}"
method="POST">

@csrf
@method('PUT')

<button
class="btn btn-success">

Approve

</button>

</form>

<hr>

<form
action="{{ route('admin.applications.reject',$application->id) }}"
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
required></textarea>

</div>

<button
class="btn btn-danger">

Reject

</button>

</form>

@elseif($application->status=='approved')

<div class="alert alert-success">

Pengajuan telah disetujui.

</div>

@else

<div class="alert alert-danger">

<strong>Pengajuan Ditolak</strong>

<br><br>

{{ $application->rejection_reason }}

</div>

@endif

<a
href="{{ route('admin.applications.index') }}"
class="btn btn-secondary mt-3">

Kembali

</a>

</div>

</div>

</div>

@endsection
