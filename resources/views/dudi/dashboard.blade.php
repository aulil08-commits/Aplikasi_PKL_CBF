@extends('layouts.app')

@section('title','Dashboard DUDI')

@section('content')
<h3>Dashboard DUDI</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(!$hasProfile)
    <div class="alert alert-warning">
        <strong>Perhatian!</strong> Profil DUDI Anda belum lengkap. 
        <a href="{{ route('dudi.profile') }}" class="alert-link">Lengkapi profil sekarang</a>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h5>Total Pengajuan</h5>
            <h2>{{ $totalPengajuan }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h5>Diterima</h5>
            <h2>{{ $pengajuanDiterima }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-warning text-white">
            <h5>Pending</h5>
            <h2>{{ $pengajuanPending }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-danger text-white">
            <h5>Ditolak</h5>
            <h2>{{ $pengajuanDitolak }}</h2>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Pengajuan PKL</h5>
            <canvas id="chartPengajuan"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h5>Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('dudi.profile') }}" class="btn btn-primary">
                    <i class="bi bi-person-circle"></i> Kelola Profil
                </a>
                <a href="{{ route('dudi.pengajuan') }}" class="btn btn-info">
                    <i class="bi bi-inbox"></i> Lihat Pengajuan ({{ $pengajuanPending }})
                </a>
                <a href="{{ route('dudi.pengajuan') }}" class="btn btn-success">
                    <i class="bi bi-clock-history"></i> Riwayat Siswa PKL
                </a>

                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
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
