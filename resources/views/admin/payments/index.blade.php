@extends('layouts.admin')

@section('title','Verifikasi Pembayaran')

@section('content')

<div class="container">

    <h2 class="mb-4">

        Verifikasi Pembayaran

    </h2>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>

                        <th>Nama</th>

                        <th>Program Beasiswa</th>

                        <th>Status</th>

                        <th width="180">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $payment->application->user->name }}

                        </td>

                        <td>

                            {{ $payment->application->scholarship->title }}

                        </td>

                        <td>

                            @if($payment->status == 'pending')

                                <span class="badge bg-warning">

                                    Pending

                                </span>

                            @elseif($payment->status == 'verified')

                                <span class="badge bg-success">

                                    Verified

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Rejected

                                </span>

                            @endif

                        </td>

                        <td>

                            <a
                                href="{{ route('admin.payments.show',$payment->id) }}"
                                class="btn btn-primary btn-sm">

                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada pembayaran.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            {{ $payments->links() }}

        </div>

    </div>

</div>

@endsection
