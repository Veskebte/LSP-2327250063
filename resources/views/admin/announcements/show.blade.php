@extends('layouts.admin')

@section('title','Detail Pengumuman')

@section('content')

<div class="card">

<div class="card-body">

<h3>

{{ $announcement->title }}

</h3>

<hr>

<p>

{!! nl2br(e($announcement->content)) !!}

</p>

<hr>

<p>

<strong>Status :</strong>

@if($announcement->status=='published')

<span class="badge bg-success">

Aktif

</span>

@else

<span class="badge bg-secondary">

Tidak Aktif

</span>

@endif

</p>

<p>

<strong>Dibuat :</strong>

{{ $announcement->created_at->format('d F Y H:i') }}

</p>

<a
href="{{ route('admin.announcements.edit',$announcement->id) }}"
class="btn btn-warning">

Edit

</a>

<a
href="{{ route('admin.announcements.index') }}"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

@endsection
