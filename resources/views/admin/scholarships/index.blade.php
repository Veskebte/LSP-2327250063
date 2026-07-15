@extends('layouts.admin')

@section('title','Kelola Beasiswa')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h2>Kelola Beasiswa</h2>

        <a href="{{ route('admin.scholarships.create') }}"
           class="btn btn-primary">

            + Tambah Beasiswa

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th>No</th>

                <th>Judul</th>

                <th>Kategori</th>

                <th>Kuota</th>

                <th>Biaya</th>

                <th>Status</th>

                <th width="220">

                    Aksi

                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($scholarships as $scholarship)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $scholarship->title }}</td>

                <td>{{ $scholarship->category }}</td>

                <td>{{ $scholarship->quota }}</td>

                <td>

                    Rp {{ number_format($scholarship->registration_fee,0,',','.') }}

                </td>

                <td>

                    @if($scholarship->status=='open')

                        <span class="badge bg-success">

                            Open

                        </span>

                    @else

                        <span class="badge bg-danger">

                            Closed

                        </span>

                    @endif

                </td>

                <td>

                    <a
                    href="{{ route('admin.scholarships.show',$scholarship->id) }}"
                    class="btn btn-info btn-sm">

                        Detail

                    </a>

                    <a
                    href="{{ route('admin.scholarships.edit',$scholarship->id) }}"
                    class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                    action="{{ route('admin.scholarships.destroy',$scholarship->id) }}"
                    method="POST"
                    class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                        onclick="return confirm('Yakin ingin menghapus beasiswa?')"
                        class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7" class="text-center">

                    Data belum tersedia.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
