@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="fw-bold text-primary text-decoration-none fs-2">BeasiswaKu</a>
            <p class="text-muted">Buat akun untuk mulai mengajukan beasiswa</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control form-control-lg" placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password">
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Ulangi password">
            </div>

            <button class="btn btn-primary btn-lg w-100 rounded-pill">Daftar</button>
        </form>

        <div class="text-center mt-4">
            <small>
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-primary fw-bold">Masuk</a>
            </small>
        </div>
    </div>
</div>
@endsection
