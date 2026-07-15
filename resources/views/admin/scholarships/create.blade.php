@extends('layouts.admin')

@section('title','Tambah Beasiswa')

@section('content')

<div class="container">

<h2>Tambah Beasiswa</h2>

<form method="POST"
action="{{ route('admin.scholarships.store') }}">

@csrf

@include('admin.scholarships.form')

<button class="btn btn-success">

Simpan

</button>

<a href="{{ route('admin.scholarships.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

@endsection
