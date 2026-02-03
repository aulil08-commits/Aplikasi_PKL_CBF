@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
<h3>Dashboard Admin</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h5>Total Siswa</h5>
            <h2>{{ $jumlahSiswa }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h5>Total DUDI</h5>
            <h2>{{ $jumlahDudi }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <h5>Total Lowongan</h5>
            <h2>{{ $totalLowongan }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-warning text-white">
            <h5>Total Pengajuan</h5>
            <h2>{{ $totalPengajuan }}</h2>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h5>Pengajuan Diterima</h5>
            <h2>{{ $pengajuanDiterima }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-warning text-white">
            <h5>Pengajuan Pending</h5>
            <h2>{{ $pengajuanPending }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-danger text-white">
            <h5>Pengajuan Ditolak</h5>
            <h2>{{ $pengajuanDitolak }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-secondary text-white">
            <h5>DUDI Belum Verifikasi</h5>
            <h2>{{ $dudiBelumVerifikasi }}</h2>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Pengguna</h5>
            <canvas id="chartUsers"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Pengajuan PKL</h5>
            <canvas id="chartPengajuan"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card p-3">
            <h5>Quick Actions</h5>

            <div class="d-grid gap-2 d-md-flex">

                <a href="{{ route('admin.users') }}" class="btn btn-primary">
                    <i class="bi bi-people"></i> Manajemen User
                </a>

                <a href="{{ route('admin.verifikasi_dudi') }}" class="btn btn-warning">
                    <i class="bi bi-shield-check"></i> Verifikasi DUDI ({{ $dudiBelumVerifikasi }})
                </a>

                {{-- ROUTE ADMIN.LOWONGAN DIHAPUS KARENA LOWONGAN DIPINDAH KE DUDI --}}
                {{-- <a href="{{ route('admin.lowongan') }}" class="btn btn-info">
                    <i class="bi bi-briefcase"></i> Manajemen Lowongan
                </a> --}}

                {{-- Statistik di-nonaktifkan karena route tidak tersedia --}}
                {{-- <a href="{{ route('admin.statistik') }}" class="btn btn-success">
                    <i class="bi bi-graph-up"></i> Statistik & Laporan
                </a> --}}

                {{-- Statistik di-nonaktifkan karena route tidak tersedia --}}
                {{-- <a href="{{ route('admin.feedback') }}" class="btn btn-secondary">
                    <i class="bi bi-chat-dots"></i> Data Feedback
                </a> --}}

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartUsers'), {
    type: 'pie',
    data: {
        labels: ["Siswa", "DUDI"],
        datasets: [{
            data: [{{ $jumlahSiswa }}, {{ $jumlahDudi }}],
            backgroundColor: ['#3b82f6', '#10b981']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true
    }
});

new Chart(document.getElementById('chartPengajuan'), {
    type: 'doughnut',
    data: {
        labels: ["Diterima", "Pending", "Ditolak"],
        datasets: [{
            data: [{{ $pengajuanDiterima }}, {{ $pengajuanPending }}, {{ $pengajuanDitolak }}],
            backgroundColor: ['#22c55e', '#eab308', '#ef4444']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true
    }
});
</script>

@endsection
