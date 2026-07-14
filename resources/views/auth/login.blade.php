@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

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

            @if($errors->has('login'))
                <div class="alert alert-danger">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <button class="btn btn-primary">
                Login
            </button>

        </form>
    </div>
@endsection
