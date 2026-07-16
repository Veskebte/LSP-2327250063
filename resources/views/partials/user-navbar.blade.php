<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">


        {{-- Logo --}}
        <a href="{{ route('home') }}" class="navbar-brand fw-bold text-primary">

            BeasiswaKu

        </a>



        {{-- Toggle Mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>



        <div class="collapse navbar-collapse" id="navbarMenu">


            <ul class="navbar-nav ms-auto align-items-lg-center">


                {{-- Semua pengguna --}}

                <li class="nav-item">

                    <a href="{{ route('home') }}" class="nav-link">

                        Tentang Kami

                    </a>

                </li>


                <li class="nav-item">

                    <a href="{{ route('scholarships.index') }}" class="nav-link">

                        Beasiswa

                    </a>

                </li>


                <li class="nav-item">

                    <a href="{{ route('announcements.index') }}" class="nav-link">

                        Pengumuman

                    </a>

                </li>



                {{-- Guest --}}

                @guest

                    <li class="nav-item">

                        <a class="nav-link" href="{{ route('login') }}">

                            Masuk

                        </a>

                    </li>

                @endguest



                {{-- User login --}}

                @auth


                    <li class="nav-item dropdown">


                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">


                            {{ Auth::user()->name }}


                        </a>



                        <ul class="dropdown-menu dropdown-menu-end">


                            <li>

                                <a class="dropdown-item" href="{{ route('application.index') }}">

                                    Status Pengajuan

                                </a>

                            </li>



                            <li>

                                <hr class="dropdown-divider">

                            </li>



                            <li>


                                <form method="POST" action="{{ route('logout') }}">

                                    @csrf


                                    <button type="submit" class="dropdown-item">

                                        Logout

                                    </button>


                                </form>


                            </li>


                        </ul>


                    </li>


                @endauth
            </ul>


        </div>


    </div>


</nav>
