@extends('layouts.admin')

@section('title','Verifikasi Pengajuan Beasiswa')

@section('content')
<div class="container-fluid px-0">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive rounded-3">
            <table class="table table-hover align-middle mb-0" style="min-width: 850px;">
                <thead class="table-dark text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="p-3 ps-4" width="60">No</th>
                        <th class="p-3">Nama Pendaftar</th>
                        <th class="p-3">Program Beasiswa</th>
                        <th class="p-3">Institusi</th>
                        <th class="p-3" width="80">IPK</th>
                        <th class="p-3" width="120">Status</th>
                        <th class="p-3 text-end pe-4" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                    <tr>
                        <td class="p-3 ps-4 text-secondary fw-medium">{{ $loop->iteration }}</td>
                        <td class="p-3">
                            <div class="fw-bold text-dark">{{ $application->user->name }}</div>
                        </td>
                        <td class="p-3">
                            <div class="text-dark text-truncate" style="max-width: 200px;" title="{{ $application->scholarship->title }}">
                                {{ $application->scholarship->title }}
                            </div>
                        </td>
                        <td class="p-3 text-secondary">{{ $application->institution_name }}</td>
                        <td class="p-3 fw-bold text-primary">{{ $application->gpa }}</td>
                        <td class="p-3">
                            @if($application->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-clock me-1"></i> Pending
                                </span>
                            @elseif($application->status == 'approved')
                                <span class="badge bg-success px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1"></i> Approved
                                bags
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Rejected
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-end pe-4">
                            <a href="{{ route('admin.applications.show', $application->id) }}" class="btn btn-primary btn-sm px-3 rounded-2 shadow-sm">
                                <i class="fa-solid fa-eye me-1 small"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class="fa-regular fa-folder-open fs-2 mb-3 d-block text-muted"></i>
                            Belum ada pengajuan berkas beasiswa masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center justify-content-md-end">
        {{ $applications->links() }}
    </div>

</div>
@endsection

