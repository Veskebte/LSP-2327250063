@extends('layouts.master')

@section('title','Ajukan Beasiswa')

@section('content')

<h2>{{ $scholarship->title }}</h2>

<form
method="POST"
action="{{ route('application.store',$scholarship->id) }}"
enctype="multipart/form-data">

@csrf

@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="mb-3">
<label>NIM</label>
<input type="text" name="nim" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Asal Perguruan Tinggi</label>
    <input
        type="text"
        name="institution_name"
        class="form-control"
        placeholder="Contoh: Universitas Multi Data Palembang"
        value="{{ old('institution_name') }}">
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" name="phone_number" class="form-control">
</div>

<div class="mb-3">
<label>Program Studi</label>
<input type="text" name="study_program" class="form-control">
</div>

<div class="mb-3">
<label>Fakultas</label>
<input type="text" name="faculty" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Semester</label>

    <select name="semester" class="form-select">

        <option value="">-- Pilih Semester --</option>

        @for($i = 1; $i <= 14; $i++)
            <option value="{{ $i }}"
                {{ old('semester') == $i ? 'selected' : '' }}>
                Semester {{ $i }}
            </option>
        @endfor

    </select>
</div>

<div class="mb-3">
<label>IPK</label>
<input type="number"
step="0.01"
name="gpa"
class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">
        Upload KTM
    </label>

    <input
        type="file"
        name="ktm_file"
        class="form-control"
        accept=".pdf,application/pdf">

    <small class="text-muted">
        Format file: <strong>PDF</strong> • Maksimal ukuran:
        <strong>1 MB</strong>
    </small>

    @error('ktm_file')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Upload Transkrip Nilai
    </label>

    <input
        type="file"
        name="transcript_file"
        class="form-control"
        accept=".pdf,application/pdf">

    <small class="text-muted">
        Format file: <strong>PDF</strong> • Maksimal ukuran:
        <strong>1 MB</strong>
    </small>

    @error('transcript_file')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Upload Surat Keterangan Aktif
    </label>

    <input
        type="file"
        name="active_student_letter"
        class="form-control"
        accept=".pdf,application/pdf">

    <small class="text-muted">
        Format file: <strong>PDF</strong> • Maksimal ukuran:
        <strong>1 MB</strong>
    </small>

    @error('active_student_letter')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror
</div>

<button class="btn btn-success">

Kirim Pengajuan

</button>

</form>

@endsection
