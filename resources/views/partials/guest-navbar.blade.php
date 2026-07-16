<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">

            <i class="fas fa-graduation-cap me-2"></i>

            BeasiswaKu

        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGuest">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarGuest">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link" href="{{ route('home') }}">

                        Tentang Kami

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="#scholarships">

                        Beasiswa

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="#announcement">

                        Pengumuman

                    </a>

                </li>

                <li class="nav-item ms-lg-3">

                    <a class="btn btn-outline-primary" href="{{ route('login') }}">

                        Masuk

                    </a>

                </li>

                <li class="nav-item ms-lg-2">

                    <a class="btn btn-primary" href="{{ route('register') }}">

                        Daftar

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>
