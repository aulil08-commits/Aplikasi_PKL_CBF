<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Si-PKL')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { 
            display: flex; 
            min-height: 100vh; 
        }
        .sidebar {
            width: 250px; 
            background: #1e293b; 
            color: white; 
            padding: 20px;
        }
        .sidebar a {
            display: block; 
            color: white; 
            text-decoration: none;
            padding: 8px; 
            margin-bottom: 5px; 
            border-radius: 6px;
        }
        .sidebar a:hover { background: #334155; }
        .content { 
            flex: 1; 
            padding: 20px; 
            background: #f8fafc; 
        }
        .role-title { 
            font-size: 14px; 
            opacity: .6; 
            margin-bottom: 5px; 
        }
    </style>
</head>

<body>

{{-- ================= SIDEBAR ================= --}}
<div class="sidebar">

    <h4>PKL System</h4>
    <hr>

    {{-- MENU SISWA --}}
    @if(Auth::user()->role == 'siswa')
        <div class="role-title">Menu Siswa</div>
        <a href="/dashboard">Dashboard</a>
        <a href="/profile">Profil</a>
        <a href="/lowongan">Cari Lowongan</a>
        <a href="/riwayat">Riwayat PKL</a>
    @endif

    {{-- MENU DUDI --}}
    @if(Auth::user()->role == 'dudi')
        <div class="role-title">Menu DUDI</div>
        <a href="/dudi/dashboard">Dashboard</a>
        <a href="/dudi/profile">Profil DUDI</a>
        <a href="/dudi/lowongan">Lowongan PKL</a>
        <a href="/dudi/pengajuan">Pengajuan PKL</a>
        <a href="/dudi/riwayat">Riwayat PKL</a>
    @endif

    {{-- MENU ADMIN --}}
    @if(Auth::user()->role == 'admin')
        <div class="role-title">Menu Admin</div>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/users">Manajemen User</a>
        <a href="/admin/jurusan">Manajemen Jurusan</a>
        <a href="{{ route('admin.verifikasi_dudi') }}">Verifikasi DUDI</a>
        <a href="/admin/statistik">Statistik</a>
        <a href="/admin/feedback">Feedback</a>
    @endif

    <hr>

    <form action="/logout" method="POST">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

{{-- ================= CONTENT ================= --}}
<div class="content">
    @yield('content')
</div>

<!-- ================= BOOTSTRAP JS UNTUK MODAL ================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
