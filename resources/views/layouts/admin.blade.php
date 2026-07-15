<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>@yield('title')</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>

        body{

            overflow-x:hidden;

            background:#f4f6f9;

        }

        .sidebar{

            width:260px;

            min-height:100vh;

            background:#1e293b;

            position:fixed;

            left:0;

            top:0;

        }

        .sidebar .brand{

            color:white;

            text-align:center;

            font-size:24px;

            padding:25px;

            font-weight:bold;

            border-bottom:1px solid rgba(255,255,255,.1);

        }

        .sidebar a{

            color:#cbd5e1;

            display:block;

            padding:15px 25px;

            text-decoration:none;

            transition:.3s;

        }

        .sidebar a:hover{

            background:#334155;

            color:white;

        }

        .content{

            margin-left:260px;

            padding:30px;

        }

        .topbar{

            background:white;

            padding:15px 25px;

            margin-bottom:25px;

            border-radius:10px;

            box-shadow:0 3px 10px rgba(0,0,0,.08);

        }

    </style>

</head>

<body>

<div class="sidebar">

<div class="brand">

Admin Panel

</div>

<a href="{{ route('admin.dashboard') }}">
    Dashboard
</a>

<a href="{{ route('admin.users.index') }}">
    Verifikasi Akun
</a>

<a href="{{ route('admin.scholarships.index') }}">
    Kelola Beasiswa
</a>

<a href="{{ route('admin.applications.index') }}">
    Verifikasi Pengajuan
</a>

<a href="{{ route('admin.payments.index') }}">
    Verifikasi Pembayaran
</a>

<a href="{{ route('admin.announcements.index') }}">
    Pengumuman
</a>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-danger w-100">
        Logout
    </button>
</form>

</div>

<div class="content">

<div class="topbar">

<h4>

@yield('title')

</h4>

</div>

@yield('content')

</div>

</body>

</html>
