@extends('layouts.admin')

@section('title','Kelola Pengumuman')

@section('content')
<div class="container-fluid px-0">

    <!-- Header & Tombol Tambah yang Responsif -->
    <div class="d-flex flex-column flex-sm-row justify-content-end align-items-end align-items-sm-center gap-3 mb-4">
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-success px-4 py-2 rounded-3 shadow-sm w-auto w-sm-auto">
            <i class="fa-solid fa-plus me-2"></i> Tambah Pengumuman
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
            <table class="table table-hover align-middle mb-0" style="min-width: 750px;">
                <thead class="table-dark text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="p-3 ps-4" width="60">No</th>
                        <th class="p-3">Judul Pengumuman</th>
                        <th class="p-3" width="130">Status</th>
                        <th class="p-3" width="150">Tanggal Terbit</th>
                        <th class="p-3 text-end pe-4" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($announcements as $announcement)
                    <tr>
                        <td class="p-3 ps-4 text-secondary fw-medium">{{ $loop->iteration }}</td>
                        <td class="p-3">
                            <div class="fw-bold text-dark text-truncate" style="max-width: 300px;" title="{{ $announcement->title }}">
                                {{ $announcement->title }}
                            </div>
                        </td>
                        <td class="p-3">
                            @if($announcement->status == 'published')
                                <span class="badge bg-success px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1 small"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-minus me-1 small"></i> Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-secondary small">
                            <i class="fa-regular fa-calendar me-1"></i> {{ $announcement->created_at->format('d M Y') }}
                        </td>
                        <td class="p-3 text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.announcements.show', $announcement->id) }}" class="btn btn-primary btn-sm px-2 rounded-2 shadow-sm" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="btn btn-warning btn-sm text-dark px-2 rounded-2 shadow-sm" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-2 rounded-2 shadow-sm" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            <i class="fa-solid fa-bullhorn fs-2 mb-3 d-block text-muted"></i>
                            Belum ada pengumuman yang diterbitkan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center justify-content-md-end">
        {{ $announcements->links() }}
    </div>

</div>
@endsection
