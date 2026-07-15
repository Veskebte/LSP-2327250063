@extends('layouts.admin')

@section('title','Edit Beasiswa')

@section('content')

<div class="container">

<h2>Edit Beasiswa</h2>

<form method="POST"
action="{{ route('admin.scholarships.update',$scholarship->id) }}">

@csrf
@method('PUT')

@include('admin.scholarships.form')

<button class="btn btn-primary">

Update

</button>

<a href="{{ route('admin.scholarships.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

@endsection
