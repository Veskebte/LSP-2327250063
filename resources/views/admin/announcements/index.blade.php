@extends('layouts.admin')

@section('title','Kelola Pengumuman')

@section('content')

<div class="container">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>

            Kelola Pengumuman

        </h2>

        <a
            href="{{ route('admin.announcements.create') }}"
            class="btn btn-success">

            <i class="fa fa-plus"></i>

            Tambah Pengumuman

        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">

                            No

                        </th>

                        <th>

                            Judul

                        </th>

                        <th width="120">

                            Status

                        </th>

                        <th width="170">

                            Tanggal

                        </th>

                        <th width="220">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($announcements as $announcement)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $announcement->title }}

                        </td>

                        <td>

                            @if($announcement->status == 'published')

                                <span class="badge bg-success">

                                    Aktif

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Tidak Aktif

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $announcement->created_at->format('d M Y') }}

                        </td>

                        <td>

                            <a
                                href="{{ route('admin.announcements.show',$announcement->id) }}"
                                class="btn btn-primary btn-sm">

                                Detail

                            </a>

                            <a
                                href="{{ route('admin.announcements.edit',$announcement->id) }}"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('admin.announcements.destroy',$announcement->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pengumuman ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada pengumuman.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            {{ $announcements->links() }}

        </div>

    </div>

</div>

@endsection
