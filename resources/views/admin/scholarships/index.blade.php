@extends('layouts.admin')

@section('title','Kelola Beasiswa')

@section('content')
<div class="container-fluid px-0">

    <!-- Header & Tombol Tambah yang Responsif -->
    <div class="d-flex flex-column flex-sm-row justify-content-end align-items-end align-items-sm-center gap-3 mb-4">
        <a href="{{ route('admin.scholarships.create') }}" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm w-auto w-sm-auto">
            <i class="fa-solid fa-plus me-2"></i> Tambah Beasiswa
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Pembungkus Tabel Modern & Aman di HP -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive rounded-3">
            <table class="table table-hover align-middle mb-0" style="min-width: 900px;">
                <thead class="table-dark text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="p-3 ps-4" width="60">No</th>
                        <th class="p-3" width="120">Thumbnail</th>
                        <th class="p-3">Judul Beasiswa</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3" width="90">Kuota</th>
                        <th class="p-3">Biaya</th>
                        <th class="p-3" width="100">Status</th>
                        <th class="p-3 text-end pe-4" width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($scholarships as $scholarship)
                    <tr>
                        <td class="p-3 ps-4 text-secondary fw-medium">{{ $loop->iteration }}</td>
                        <td class="p-3">
                            @if($scholarship->thumbnail)
                                <img src="{{ asset('storage/'.$scholarship->thumbnail) }}"
                                     alt="Thumbnail"
                                     style="width: 80px; height: 50px; object-fit: cover;"
                                     class="rounded border shadow-sm">
                            @else
                                <div class="bg-light text-center rounded text-muted border small d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                    <i class="fa-regular fa-image me-1"></i> Kosong
                                </div>
                            @endif
                        </td>
                        <td class="p-3">
                            <div class="fw-bold text-dark text-truncate" style="max-width: 250px;" title="{{ $scholarship->title }}">
                                {{ $scholarship->title }}
                            </div>
                        </td>
                        <td class="p-3 text-secondary"><span class="badge bg-light text-dark border">{{ $scholarship->category }}</span></td>
                        <td class="p-3 fw-bold text-dark">{{ $scholarship->quota }} <span class="text-muted small fw-normal">Siswa</span></td>
                        <td class="p-3 fw-medium text-dark">
                            Rp {{ number_format($scholarship->registration_fee, 0, ',', '.') }}
                        </td>
                        <td class="p-3">
                            @if($scholarship->status == 'open')
                                <span class="badge bg-success px-3 py-2 rounded-2">
                                    <i class="fa-solid fa-lock-open me-1 small"></i> Open
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-2">
                                    <i class="fa-solid fa-lock me-1 small"></i> Closed
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.scholarships.show', $scholarship->id) }}" class="btn btn-info btn-sm text-white px-2 rounded-2 shadow-sm" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.scholarships.edit', $scholarship->id) }}" class="btn btn-warning btn-sm text-dark px-2 rounded-2 shadow-sm" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.scholarships.destroy', $scholarship->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus beasiswa?')" class="btn btn-danger btn-sm px-2 rounded-2 shadow-sm" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-secondary">
                            <i class="fa-regular fa-folder-open fs-2 mb-3 d-block text-muted"></i>
                            Data beasiswa belum tersedia atau belum ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

