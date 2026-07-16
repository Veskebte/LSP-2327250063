<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* Sidebar - Default Desktop */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding: 20px;
            z-index: 1040;
        }

        /* Brand */
        .brand {
            font-size: 24px;
            font-weight: 700;
            color: #2563eb;
            padding: 15px;
            margin-bottom: 20px;
        }

        /* Menu */
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 12px;
            color: #475569;
            text-decoration: none;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* Logout */
        .logout-btn {
            margin-top: 30px;
        }

        /* Content - Default Desktop */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
            margin-bottom: 25px;
        }

        /* Perbaikan Responsif Mobile (Breakpoint MD ke bawah) */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                position: fixed;
                height: 100vh;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <!-- Bagian Sidebar yang Baru -->
    <div class="sidebar" id="sidebarMenu">
        <div class="brand">
            <i class="fa-solid me-2"></i>Beasiswaku
        </div>


        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Verifikasi Akun
        </a>

        <a href="{{ route('admin.scholarships.index') }}"
            class="{{ request()->routeIs('admin.scholarships.*') ? 'active' : '' }}">
            <i class="fa-solid fa-school"></i> Kelola Beasiswa
        </a>

        <a href="{{ route('admin.applications.index') }}"
            class="{{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-lines"></i> Pengajuan
        </a>

        <a href="{{ route('admin.payments.index') }}"
            class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-money-bill-transfer"></i> Pembayaran
        </a>

        <a href="{{ route('admin.announcements.index') }}"
            class="{{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
            <i class="fa-solid fa-bullhorn"></i> Pengumuman
        </a>

        <div class="logout-btn">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger w-100 rounded-3">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Content Area -->
    <div class="content">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <!-- Tombol Hamburger (Hanya muncul di HP/Tablet) -->
                <button class="btn btn-light d-lg-none-custom d-inline-block border" onclick="toggleSidebar()"
                    id="hamburgerBtn">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h4 class="mb-0 fw-bold">@yield('title')</h4>
            </div>

            <!-- Info Admin Ringkas di Kanan Topbar -->
            <div class="text-secondary small d-none d-sm-block">
                <i class="fa-regular fa-user-circle me-1"></i> Admin Panel
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Ringan Toggle Sidebar -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const backdrop = document.getElementById('sidebarBackdrop');

            sidebar.classList.toggle('show');
            backdrop.classList.toggle('d-none');
        }
    </script>
</body>

</html>
