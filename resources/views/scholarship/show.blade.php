@extends('layouts.master')

@section('title','Detail Beasiswa')

@section('content')

<div class="card">

<div class="card-header">

<h3>

{{ $scholarship->title }}

</h3>

</div>

<div class="card-body">

<p>

{{ $scholarship->description }}

</p>

<p>

<strong>Kategori :</strong>

{{ $scholarship->category }}

</p>

<p>

<strong>IPK Minimal :</strong>

{{ $scholarship->minimum_gpa }}

</p>

<p>

<strong>Kuota :</strong>

{{ $scholarship->quota }}

</p>

<p>

<strong>Pendaftaran :</strong>

{{ $scholarship->registration_start }}

-

{{ $scholarship->registration_end }}

</p>

@if(Auth::check())

<a
href="{{ route('application.create',$scholarship->id) }}"
class="btn btn-success">

Ajukan Beasiswa

</a>

@else

<a
href="{{ route('login') }}"
class="btn btn-primary">

Login untuk Mengajukan

</a>

@endif

</div>

</div>

@endsection
