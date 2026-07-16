@extends('layouts.master')

@section('title', 'Status Pengajuan')

@section('content')

    <div class="container-fluid py-4 px-4">

        <h2 class="mb-4 fw-bold">

            Status Pengajuan Beasiswa

        </h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="70">No</th>

                        <th>Beasiswa</th>

                        <th width="180">Tanggal</th>

                        <th width="150">Status</th>

                        <th width="120">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($applications as $application)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>

                                <strong>

                                    {{ $application->scholarship->title }}

                                </strong>

                            </td>

                            <td>

                                {{ $application->created_at->format('d M Y') }}

                            </td>

                            <td>

                                @if ($application->status == 'pending')
                                    <span class="badge bg-warning text-dark">

                                        Pending

                                    </span>
                                @elseif($application->status == 'approved')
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

                                <a href="{{ route('application.show', $application->id) }}" class="btn btn-sm btn-primary">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center py-5">

                                Belum ada pengajuan.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
