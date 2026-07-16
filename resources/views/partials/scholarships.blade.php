<section id="scholarships" class="py-5 bg-light">

    <div class="container">

        <h2 class="text-center mb-5">

            Program Beasiswa

        </h2>

        <div class="row">

            @foreach ($scholarships as $scholarship)
                <div class="col-lg-4 mb-4">

                    <div class="card h-100 shadow-sm">

                        <div class="card-body">

                            <h4>

                                {{ $scholarship->title }}

                            </h4>

                            <p>

                                {{ Str::limit($scholarship->description, 120) }}

                            </p>

                            <p>

                                <strong>Kuota :</strong>

                                {{ $scholarship->quota }}

                            </p>

                            <p>

                                <strong>IPK Minimal :</strong>

                                {{ $scholarship->minimum_gpa }}

                            </p>

                            @if ($scholarship->status == 'open')
                                <span class="badge bg-success">

                                    Dibuka

                                </span>
                            @else
                                <span class="badge bg-danger">

                                    Ditutup

                                </span>
                            @endif

                            <div class="mt-3">

                                <a href="{{ route('scholarships.show', $scholarship->id) }}" class="btn btn-primary">

                                    Lihat Detail

                                </a>

                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>
