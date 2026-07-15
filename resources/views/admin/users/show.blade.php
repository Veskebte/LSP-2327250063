@extends('layouts.admin')

@section('title','Detail Pengguna')

@section('content')

<div class="container">

    <h2>Detail Pengguna</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mt-4">

        <div class="card-body">

            <p>
                <strong>Nama</strong><br>
                {{ $user->name }}
            </p>

            <p>
                <strong>Email</strong><br>
                {{ $user->email }}
            </p>

            <p>
                <strong>Role</strong><br>
                {{ ucfirst($user->role) }}
            </p>

            <p>
                <strong>Status Saat Ini</strong><br>

                @if($user->status == 'pending')

                    <span class="badge bg-warning">
                        Pending
                    </span>

                @elseif($user->status == 'approved')

                    <span class="badge bg-success">
                        Approved
                    </span>

                @else

                    <span class="badge bg-danger">
                        Rejected
                    </span>

                @endif

            </p>

            <hr>

            <h5>Verifikasi Akun</h5>

            <form action="{{ route('admin.users.status',$user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Ubah Status
                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="pending"
                            {{ $user->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="approved"
                            {{ $user->status == 'approved' ? 'selected' : '' }}>
                            Approved
                        </option>

                        <option value="rejected"
                            {{ $user->status == 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Simpan Perubahan

                </button>

            </form>

            <hr>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection
