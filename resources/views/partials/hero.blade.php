<div class="container-fluid p-0">

    <div class="position-relative w-100 hero">

        <img src="{{ asset('images/bghome.png') }}" class="hero-image">

        <div class="hero-overlay">

            <div class="container h-100">

                <div class="row h-100 align-items-center justify-content-end">

                    <div class="col-lg-6 text-white text-end">

                        <small class="text-uppercase fw-semibold">

                            Sistem Informasi Pengajuan Beasiswa

                        </small>

                        <h1 class="display-3 fw-bold mt-3">

                            Raih Masa Depanmu Bersama
                            <span class="text-warning">

                                BeasiswaKu

                            </span>

                        </h1>

                        <p class="fs-5 mt-4">

                            Temukan berbagai program beasiswa,
                            lakukan pengajuan secara online,
                            unggah bukti pembayaran,
                            serta pantau proses seleksi
                            dengan mudah dalam satu platform.

                        </p>

                        {{-- <div class="mt-4">

                            <a
                                href="#scholarships"
                                class="btn btn-primary btn-lg px-4">

                                Lihat Beasiswa

                            </a>

                            @guest

                            <a
                                href="{{ route('register') }}"
                                class="btn btn-outline-light btn-lg px-4 ms-2">

                                Daftar Sekarang

                            </a>

                            @endguest

                        </div> --}}

                        <div
                            class="mt-4 d-flex flex-wrap gap-3 justify-content-center justify-content-md-end align-items-center">

                            <a href="#scholarships" class="btn btn-primary btn-lg px-4">

                                Lihat Beasiswa

                            </a>

                            @guest

                                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">

                                    Daftar Sekarang

                                </a>

                            @endguest

                        </div>



                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
