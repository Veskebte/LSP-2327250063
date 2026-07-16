@extends('layouts.master')

@section('title', 'Pembayaran Beasiswa')

@section('content')

    <div class="container py-5">

        <h2 class="fw-bold mb-4">
            Pembayaran Beasiswa
        </h2>

        {{-- Success --}}
        @if (session('success'))
            <div class="alert alert-success">

                {{ session('success') }}

            </div>

            <div class="text-end mb-4">

                <a href="{{ route('application.show', $application->id) }}" class="btn btn-primary">

                    ← Kembali

                </a>

            </div>
        @endif

        {{-- Error --}}
        @if (session('error'))
            <div class="alert alert-danger">

                {{ session('error') }}

            </div>
        @endif

        {{-- Validation Error --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Informasi Program --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">

            <div class="card-header bg-primary text-white rounded-top-4">

                <strong>Informasi Program</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>

                        <th width="250">Program Beasiswa</th>

                        <td>{{ $application->scholarship->title }}</td>

                    </tr>

                    <tr>

                        <th>Nama Pendaftar</th>

                        <td>{{ $application->user->name }}</td>

                    </tr>

                    <tr>

                        <th>Email</th>

                        <td>{{ $application->user->email }}</td>

                    </tr>

                    <tr>

                        <th>Nominal Pembayaran</th>

                        <td>

                            <span class="fw-bold text-success">

                                Rp {{ number_format($application->scholarship->registration_fee, 0, ',', '.') }}

                            </span>

                        </td>

                    </tr>

                </table>

            </div>

        </div>


        {{-- Rekening --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">

            <div class="card-header bg-success text-white rounded-top-4">

                <strong>Transfer Pembayaran</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>

                        <th width="250">Bank</th>

                        <td>{{ $application->scholarship->bank_name }}</td>

                    </tr>

                    <tr>

                        <th>Nomor Rekening</th>

                        <td>{{ $application->scholarship->account_number }}</td>

                    </tr>

                    <tr>

                        <th>Atas Nama</th>

                        <td>{{ $application->scholarship->account_name }}</td>

                    </tr>

                </table>

            </div>

        </div>


        {{-- Jika pembayaran ditolak --}}
        @if ($application->payment && $application->payment->status == 'rejected')
            <div class="alert alert-warning">

                <strong>Pembayaran Ditolak</strong>

                <hr>

                {{ $application->payment->rejection_reason }}

                <br><br>

                Silakan upload ulang bukti pembayaran.

            </div>
        @endif


        {{-- Jika pembayaran sudah pending --}}
        @if ($application->payment && $application->payment->status == 'pending')
            <div class="alert alert-info">

                Bukti pembayaran Anda sedang diverifikasi oleh admin.

            </div>

            <div class="text-end">

                <a href="{{ route('application.show', $application->id) }}" class="btn btn-primary">

                    ← Kembali

                </a>

            </div>

            {{-- Jika sudah diverifikasi --}}
        @elseif($application->payment && $application->payment->status == 'verified')
            <div class="alert alert-success">

                Pembayaran berhasil diverifikasi.

                Terima kasih.

            </div>

            <div class="text-end">

                <a href="{{ route('application.show', $application->id) }}" class="btn btn-primary">

                    ← Kembali

                </a>

            </div>

            {{-- Form Upload --}}
        @else
            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-header bg-info text-white rounded-top-4">

                    <strong>Upload Bukti Pembayaran</strong>

                </div>

                <div class="card-body">

                    <form action="{{ route('payment.store', $application->id) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                Bukti Pembayaran

                            </label>

                            <input type="file" name="payment_proof" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                required>

                            <small class="text-muted">

                                Format PDF/JPG/PNG (Maks. 2 MB)

                            </small>

                            @error('payment_proof')
                                <div class="text-danger mt-2">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-success">

                                Kirim Bukti Pembayaran

                            </button>

                            <a href="{{ route('application.show', $application->id) }}" class="btn btn-outline-secondary">

                                ← Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>
        @endif

    </div>

@endsection
