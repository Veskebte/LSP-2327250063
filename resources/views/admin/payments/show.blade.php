@extends('layouts.admin')

@section('title','Detail Pembayaran')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-light border rounded-3 px-3 shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-money-check-dollar text-primary me-2"></i> Rincian Pembayaran</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Nama Pengirim</label>
                            <div class="p-3 bg-light rounded-3 fw-bold text-dark">{{ $payment->application->user->name }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Alamat Email</label>
                            <div class="p-3 bg-light rounded-3 text-secondary text-truncate" title="{{ $payment->application->user->email }}">{{ $payment->application->user->email }}</div>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Program Beasiswa</label>
                            <div class="p-3 bg-light rounded-3 text-dark fw-medium">{{ $payment->application->scholarship->title }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Tanggal Transaksi</label>
                            <div class="p-3 bg-light rounded-3 text-dark">
                                <i class="fa-regular fa-calendar-check me-1 text-secondary"></i> {{ $payment->payment_date }}
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small text-uppercase fw-semibold mb-1">Nominal Transfer</label>
                            <div class="p-3 bg-primary-subtle text-primary rounded-3 fw-bold fs-5 py-2">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Lampiran Bukti Pembayaran -->
                    <div class="mt-4 pt-3 border-top">
                        <label class="text-muted small text-uppercase fw-semibold mb-2">Dokumen Bukti Transfer</label>
                        <a href="{{ asset('storage/'.$payment->payment_proof) }}" target="_blank" class="btn btn-outline-dark p-3 w-100 rounded-3 text-start d-flex align-items-center gap-3">
                            <i class="fa-solid fa-receipt text-success fs-3"></i>
                            <div>
                                <div class="fw-bold small text-dark">Lihat Bukti Pembayaran</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Buka Gambar / Dokumen Transaksi</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-shield-halved text-secondary me-2"></i> Status & Verifikasi</h5>
                </div>
                <div class="card-body px-4 pb-4">

                    @if($payment->status == 'pending')
                        <!-- Opsi Approve Pembayaran -->
                        <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST" class="mb-4">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-lg fs-6 w-100 rounded-3 shadow-sm py-2.5">
                                <i class="fa-solid fa-circle-check me-2"></i> Verifikasi Pembayaran
                            </button>
                        </form>

                        <div class="border-top my-3 pt-3 text-center text-muted small fw-semibold text-uppercase">Atau Tolak Transaksi</div>

                        <!-- Opsi Reject Pembayaran -->
                        <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-semibold">Alasan Penolakan Pembayaran</label>
                                <textarea name="rejection_reason" class="form-control border rounded-3 fs-6" rows="4" placeholder="Tulis alasan penolakan, misalnya: Bukti transfer tidak terbaca atau nominal tidak sesuai..." required>{{ old('rejection_reason') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 rounded-3 py-2">
                                <i class="fa-solid fa-circle-xmark me-2"></i> Tolak Pembayaran
                            </button>
                        </form>

                    @elseif($payment->status == 'verified')
                        <!-- Status Terverifikasi -->
                        <div class="alert alert-success border-0 p-4 text-center rounded-3 mb-0 shadow-sm">
                            <i class="fa-solid fa-circle-check fs-1 d-block mb-3 text-success"></i>
                            <h6 class="fw-bold text-dark">Pembayaran Terverifikasi</h6>
                            <span class="small text-secondary">Dana pendaftaran sudah masuk ke sistem dan dikonfirmasi sah.</span>
                        </div>

                    @else
                        <!-- Status Ditolak -->
                        <div class="alert alert-danger border-0 p-4 rounded-3 mb-0 shadow-sm">
                            <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                                <i class="fa-solid fa-circle-xmark fs-4"></i>
                                <h6 class="fw-bold mb-0">Pembayaran Ditolak</h6>
                            </div>
                            <div class="bg-white bg-opacity-75 p-3 rounded-2 text-dark border small mt-2">
                                <strong class="text-secondary small d-block mb-1">Alasan Penolakan:</strong>
                                "{{ $payment->rejection_reason }}"
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

