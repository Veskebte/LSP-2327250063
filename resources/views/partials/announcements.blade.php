<section id="announcement" class="py-5">


    <div class="container">


        <h2 class="text-center mb-5">

            Pengumuman Terbaru

        </h2>



        <div class="row">


            @forelse($announcements as $announcement)
                <div class="col-lg-4 col-md-6 mb-4">


                    <div class="card shadow-sm border-0 rounded-4 h-100">


                        <div class="card-body">


                            <span class="badge bg-warning text-dark">

                                Pengumuman

                            </span>


                            <h5 class="fw-bold mt-3">

                                {{ $announcement->title }}

                            </h5>



                            <p class="text-muted small">

                                {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : '-' }}

                            </p>



                            <p>

                                {{ Str::limit($announcement->content, 120) }}

                            </p>



                            <a href="{{ route('announcements.show', $announcement->id) }}"
                                class="btn btn-primary btn-sm">

                                Selengkapnya →

                            </a>


                        </div>


                    </div>


                </div>


            @empty


                <div class="col-12 text-center">

                    <p class="text-muted">

                        Belum ada pengumuman.

                    </p>

                </div>
            @endforelse


        </div>


    </div>


</section>
