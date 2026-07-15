@extends('layouts.admin')

@section('title','Verifikasi Pengajuan Beasiswa')

@section('content')

<div class="container">

<h2 class="mb-4">
Verifikasi Pengajuan Beasiswa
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

            <th>Beasiswa</th>

            <th>Institusi</th>

            <th>IPK</th>

            <th>Status</th>

            <th width="120">Aksi</th>

        </tr>

    </thead>

    <tbody>

    @forelse($applications as $application)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $application->user->name }}</td>

        <td>{{ $application->scholarship->title }}</td>

        <td>{{ $application->institution_name }}</td>

        <td>{{ $application->gpa }}</td>

        <td>

            @if($application->status=='pending')

                <span class="badge bg-warning">

                    Pending

                </span>

            @elseif($application->status=='approved')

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
                href="{{ route('admin.applications.show',$application->id) }}"
                class="btn btn-primary btn-sm">

                Detail

            </a>

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="7" class="text-center">

            Belum ada pengajuan.

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

{{ $applications->links() }}

</div>

@endsection
