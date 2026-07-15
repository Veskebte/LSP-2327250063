@extends('layouts.master')

@section('title','Pembayaran')

@section('content')

<div class="container">

    <h2 class="mb-4">

        Pembayaran Beasiswa

    </h2>

    {{-- Success --}}
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    {{-- Error --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Informasi Beasiswa --}}

    <div class="card mb-4">

        <div class="card-header bg-primary text-white">

            Informasi Program

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>

                    <th width="250">

                        Program Beasiswa

                    </th>

                    <td>

                        {{ $application->scholarship->title }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Nama Pendaftar

                    </th>

                    <td>

                        {{ $application->user->name }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Email

                    </th>

                    <td>

                        {{ $application->user->email }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Nominal Pembayaran

                    </th>

                    <td>

                        <strong class="text-success">

                            Rp {{ number_format($application->scholarship->registration_fee,0,',','.') }}

                        </strong>

                    </td>

                </tr>

            </table>

        </div>

    </div>



    {{-- Rekening Tujuan --}}

    <div class="card mb-4">

        <div class="card-header bg-success text-white">

            Transfer Pembayaran

        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>

                    <th width="250">

                        Bank

                    </th>

                    <td>

                        {{ $application->scholarship->bank_name }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Nomor Rekening

                    </th>

                    <td>

                        {{ $application->scholarship->account_number }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Atas Nama

                    </th>

                    <td>

                        {{ $application->scholarship->account_name }}

                    </td>

                </tr>

            </table>

        </div>

    </div>


    {{-- Upload Bukti Pembayaran --}}

    <div class="card">

        <div class="card-header bg-info text-white">

            Upload Bukti Pembayaran

        </div>

        <div class="card-body">
            @if(session('error'))

                <div class="alert alert-danger">

                {{ session('error') }}

                </div>

                @endif

                @if($application->payment &&
                $application->payment->status=='rejected')

                <div class="alert alert-warning">

                Pembayaran sebelumnya ditolak.

                <br><br>

                <strong>Alasan:</strong>

                <br>

                {{ $application->payment->rejection_reason }}

                <br><br>

                Silakan upload ulang bukti pembayaran.

                </div>

            @endif

            <form

                method="POST"

                action="{{ route('payment.store',$application->id) }}"

                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Bukti Pembayaran (PDF)

                    </label>

                    <input

                        type="file"

                        class="form-control"

                        name="payment_proof"

                        accept=".pdf">

                    <small class="text-muted">

                        Format PDF dengan ukuran maksimal 1 MB.

                    </small>

                </div>

                <button

                    class="btn btn-success">

                    Kirim Bukti Pembayaran

                </button>

                <a

                    href="{{ route('application.show',$application->id) }}"

                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection
