@extends('layouts.admin')

@section('title','Kelola Pengguna')

@section('content')

<div class="container">

<h2 class="mb-4">

Verifikasi Pengguna

</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Status</th>

<th width="180">

Aksi

</th>

</tr>

</thead>

<tbody>

@forelse($users as $user)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $user->name }}

</td>

<td>

{{ $user->email }}

</td>

<td>

@if($user->status=='pending')

<span class="badge bg-warning">

Pending

</span>

@elseif($user->status=='approved')

<span class="badge bg-success">

Approved

</span>

@else

<span class="badge bg-danger">

Rejected

</span>

@endif

</td>

<td>

<a
href="{{ route('admin.users.show',$user->id) }}"
class="btn btn-primary btn-sm">

Detail

</a>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

Belum ada data.

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $users->links() }}

</div>

@endsection
