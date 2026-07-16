@extends('layouts.admin')

@section('title','Verifikasi Pengguna')

@section('content')
<div class="container-fluid px-0">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="table-responsive rounded-3">
            <table class="table table-hover align-middle mb-0"> <!-- align-middle membuat konten vertikal sejajar rapi -->
                <thead class="table-light text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4" width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="pe-4 text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </td>
                            <td class="text-secondary">{{ $user->email }}</td>
                            <td>
                                @if($user->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-2 fw-semibold">
                                        <i class="fa-solid fa-clock me-1"></i> Pending
                                    </span>
                                @elseif($user->status == 'approved')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-2 fw-semibold">
                                        <i class="fa-solid fa-circle-check me-1"></i> Approved
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-2 fw-semibold">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-primary btn-sm px-3 rounded-2 shadow-sm">
                                    <i class="fa-solid fa-eye me-1 small"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fa-regular fa-folder-open fs-2 mb-3 d-block text-muted"></i>
                                Belum ada data pengguna yang perlu diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center justify-content-md-end">
        {{ $users->links() }}
    </div>

</div>
@endsection
