@extends('layouts.auth')

@section('title', 'Login')


@section('content')


    <div class="auth-wrapper">


        <div class="auth-card">


            <div class="text-center mb-4">


                <a href="{{ route('home') }}" class="fw-bold text-primary text-decoration-none fs-2">

                    BeasiswaKu

                </a>


                <p class="text-muted">

                    Masuk untuk mengakses layanan beasiswa

                </p>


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



            <form method="POST" action="{{ route('login.process') }}">


                @csrf



                <div class="mb-3">


                    <label class="form-label">

                        Email

                    </label>


                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email"
                        value="{{ old('email') }}">


                </div>



                <div class="mb-4">


                    <label class="form-label">

                        Password

                    </label>


                    <input type="password" name="password" class="form-control form-control-lg"
                        placeholder="Masukkan password">


                </div>



                <button class="btn btn-primary btn-lg w-100 rounded-pill">


                    Masuk


                </button>


            </form>



            <div class="text-center mt-4">


                <small>

                    Belum memiliki akun?

                    <a href="{{ route('register') }}" class="text-primary fw-bold">

                        Daftar Sekarang

                    </a>


                </small>


            </div>



        </div>


    </div>


@endsection
