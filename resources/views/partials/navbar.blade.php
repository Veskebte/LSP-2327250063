<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('scholarships.index') }}">
            A Scholarship Pr.
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                    Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('scholarships.index') }}">
                        Beasiswa
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            Register
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item">
                        <a
                        class="nav-link"
                        href="{{ route('application.index') }}">

                        Status Pengajuan

                        </a>

                    </li>
                    <li class="nav-item">
                        <span class="nav-link">
                            Halo, {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                                <button class="btn btn-danger btn-sm">
                                    Logout
                                </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
