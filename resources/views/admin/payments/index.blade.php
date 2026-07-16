@extends('layouts.admin')

@section('title','Verifikasi Pembayaran')

@section('content')
<div class="container-fluid px-0">


    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive rounded-3">
            <table class="table table-hover align-middle mb-0" style="min-width: 750px;">
                <thead class="table-dark text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="p-3 ps-4" width="60">No</th>
                        <th class="p-3">Nama Pengirim</th>
                        <th class="p-3">Program Beasiswa</th>
                        <th class="p-3" width="140">Status</th>
                        <th class="p-3 text-end pe-4" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td class="p-3 ps-4 text-secondary fw-medium">{{ $loop->iteration }}</td>
                        <td class="p-3">
                            <div class="fw-bold text-dark">{{ $payment->application->user->name }}</div>
                        </td>
                        <td class="p-3">
                            <div class="text-secondary text-truncate" style="max-width: 250px;" title="{{ $payment->application->scholarship->title }}">
                                {{ $payment->application->scholarship->title }}
                            </div>
                        </td>
                        <td class="p-3">
                            @if($payment->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-clock me-1"></i> Pending
                                </span>
                            @elseif($payment->status == 'verified')
                                <span class="badge bg-success px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1"></i> Verified
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-2 fw-semibold">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Rejected
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-end pe-4">
                            <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-primary btn-sm px-3 rounded-2 shadow-sm">
                                <i class="fa-solid fa-eye me-1 small"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            <i class="fa-solid fa-money-bill-transfer fs-2 mb-3 d-block text-muted"></i>
                            Belum ada riwayat transaksi pembayaran masuk.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center justify-content-md-end">
        {{ $payments->links() }}
    </div>

</div>
@endsection

