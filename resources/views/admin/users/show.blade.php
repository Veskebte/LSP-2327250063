@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
    <div class="container-fluid px-0">
        <div class="mb-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light border rounded-3 px-3 shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-user-gear me-2 text-primary"></i> Profil
                            Pengguna</h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Nama Lengkap</label>
                                <div class="p-3 bg-light rounded-3 fw-bold text-dark">{{ $user->name }}</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Alamat Email</label>
                                <div class="p-3 bg-light rounded-3 text-secondary text-truncate"
                                    title="{{ $user->email }}">{{ $user->email }}</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Hak Akses / Role</label>
                                <div class="p-3 bg-light rounded-3 text-dark">
                                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-2 fw-semibold">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Status Saat Ini</label>
                                <div class="p-3 bg-light rounded-3">
                                    @if ($user->status == 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-2 fw-semibold">
                                            <i class="fa-solid fa-clock me-1"></i> Pending
                                        </span>
                                    @elseif($user->status == 'approved')
                                        <span class="badge bg-success px-3 py-2 rounded-2 fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i> Approved
                                        </span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2 rounded-2 fw-semibold">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Rejected
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-shield-halved me-2 text-success"></i>
                            Tindakan Verifikasi</h5>
                    </div>
                    <div class="card-body px-4 pb-4 d-flex flex-column justify-content-between">
                        <form action="{{ route('admin.users.status', $user->id) }}" method="POST"
                            class="h-100 d-flex flex-column justify-content-between gap-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="form-label text-secondary small fw-semibold text-uppercase">Ubah Status
                                    Akun</label>
                                <select name="status" class="form-select form-select-lg border rounded-3 fs-6">
                                    <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="approved" {{ $user->status == 'approved' ? 'selected' : '' }}>
                                        Approved
                                    </option>
                                    <option value="rejected" {{ $user->status == 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                </select>
                                <div class="form-text text-muted mt-2 small">
                                    Perubahan status akan langsung berdampak pada hak akses login pengguna ini.
                                </div>
                            </div>

                            <button class="btn btn-success btn-lg fs-6 px-4 py-2.5 rounded-3 shadow-sm w-100">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
