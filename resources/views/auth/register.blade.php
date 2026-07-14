@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <form action="{{ route('register.process') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input
                type="password"
                name="password"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input
                type="password"
                name="password_confirmation"
                class="form-control">
            </div>

            <button class="btn btn-success">
                Daftar
            </button>
        </form>
    </div>
@endsection
