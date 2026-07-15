@extends('layouts.master')

@section('title','Detail Beasiswa')

@section('content')

<div class="container">

    <h2 class="mb-4">{{ $scholarship->title }}</h2>

    <div class="card">

        <div class="card-header bg-primary text-white">

            Informasi Beasiswa

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>
                    <th width="250">Kategori</th>
                    <td>{{ $scholarship->category }}</td>
                </tr>

                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $scholarship->description }}</td>
                </tr>

                <tr>
                    <th>Minimal IPK</th>
                    <td>{{ $scholarship->minimum_gpa }}</td>
                </tr>

                <tr>
                    <th>Kuota</th>
                    <td>{{ $scholarship->quota }} Orang</td>
                </tr>

                <tr>
                    <th>Pendaftaran</th>
                    <td>
                        {{ \Carbon\Carbon::parse($scholarship->registration_start)->format('d M Y') }}
                        -
                        {{ \Carbon\Carbon::parse($scholarship->registration_end)->format('d M Y') }}
                    </td>
                </tr>

                <tr>
                    <th>Status</th>

                    <td>

                        @if($scholarship->status=="open")

                            <span class="badge bg-success">

                                Dibuka

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Ditutup

                            </span>

                        @endif

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header bg-success text-white">

            Informasi Pembayaran

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>

                    <th width="250">

                        Biaya Registrasi

                    </th>

                    <td>

                        Rp {{ number_format($scholarship->registration_fee,0,',','.') }}

                    </td>

                </tr>

                <tr>

                    <th>Bank</th>

                    <td>{{ $scholarship->bank_name }}</td>

                </tr>

                <tr>

                    <th>Nomor Rekening</th>

                    <td>{{ $scholarship->account_number }}</td>

                </tr>

                <tr>

                    <th>Atas Nama</th>

                    <td>{{ $scholarship->account_name }}</td>

                </tr>

            </table>

        </div>

    </div>

    <div class="mt-3">

        @auth

            @if($scholarship->status=="open")

                <a
                    href="{{ route('application.create',$scholarship->id) }}"
                    class="btn btn-primary">

                    Ajukan Beasiswa

                </a>

            @endif

        @else


        <a
            href="{{ route('login') }}?redirect={{ urlencode(route('application.create',$scholarship->id)) }}"
            class="btn btn-primary">

            Login untuk Mengajukan

        </a>

        @endauth

        <a
            href="{{ route('dashboard') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection
