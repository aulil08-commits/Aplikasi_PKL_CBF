@extends('layouts.app')

@section('title','Dashboard Siswa')

@section('content')
<h3>Dashboard Siswa</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('warning'))
    <div class="alert alert-warning">{{ session('warning') }}</div>
@endif

@php
    use Illuminate\Support\Facades\Auth;
    use App\Models\PengajuanPkl;
    use App\Models\SiswaProfile;
    
    $user = Auth::user();
    $profile = SiswaProfile::where('user_id', $user->id)->first();
    $pengajuanDiterima = PengajuanPkl::where('siswa_id', $user->id)->where('status', 'diterima')->count();
    $pengajuanDitolak = PengajuanPkl::where('siswa_id', $user->id)->where('status', 'ditolak')->count();
    $pengajuanPending = PengajuanPkl::where('siswa_id', $user->id)->where('status', 'pending')->count();
@endphp

@if(!$profile)
    <div class="alert alert-warning">
        <strong>Perhatian!</strong> Silakan lengkapi profil Anda terlebih dahulu untuk mengakses semua fitur.
        <a href="{{ route('siswa.profile.edit') }}" class="btn btn-sm btn-warning ms-2">Lengkapi Profil</a>
    </div>
@endif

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
        <div class="card p-3 bg-info text-white">
            <h5>Total Pengajuan</h5>
            <h2>{{ $pengajuanDiterima + $pengajuanDitolak + $pengajuanPending }}</h2>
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
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card p-3">
            <h5>Quick Actions</h5>
            <div class="d-grid gap-2 d-md-flex">
                <a href="{{ route('siswa.profile') }}" class="btn btn-primary">
                    <i class="bi bi-person"></i> Profil Saya
                </a>
                <a href="{{ route('siswa.lowongan.list') }}" class="btn btn-success">
                    <i class="bi bi-star"></i> Lowongan & Rekomendasi PKL (CBF)
                </a>
                <a href="{{ route('siswa.riwayat') }}" class="btn btn-warning">
                    <i class="bi bi-clock-history"></i> Riwayat PKL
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
