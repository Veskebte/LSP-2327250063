@extends('layouts.master')

@section('title','Status Pengajuan')

@section('content')

<h2>Status Pengajuan Beasiswa</h2>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Beasiswa</th>

<th>Tanggal</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($applications as $index => $application)

<tr>

<td>{{ $index+1 }}</td>

<td>{{ $application->scholarship->title }}</td>

<td>{{ $application->created_at->format('d M Y') }}</td>

<td>

@if($application->status=="pending")

<span class="badge bg-warning">

Pending

</span>

@elseif($application->status=="approved")

<span class="badge bg-success">

Diterima

</span>

@else

<span class="badge bg-danger">

Ditolak

</span>

@endif

</td>

<td>

<a
href="{{ route('application.show',$application->id) }}"
class="btn btn-primary btn-sm">

Detail

</a>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

Belum ada pengajuan.

</td>

</tr>

@endforelse

</tbody>

</table>

@endsection
