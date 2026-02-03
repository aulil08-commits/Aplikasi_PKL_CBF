@extends('layouts.app')

@section('title','Statistik & Laporan')

@section('content')
<h3>Statistik & Laporan Aktivitas</h3>
<hr>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h5>Total Siswa</h5>
            <h2>{{ $totalSiswa }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h5>Total DUDI</h5>
            <h2>{{ $totalDudi }}</h2>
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
            <h5>DUDI Terverifikasi</h5>
            <h2>{{ $dudiTerverifikasi }}</h2>
        </div>
    </div>
</div>

<div class="row">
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

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Verifikasi DUDI</h5>
            <canvas id="chartVerifikasi"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Siswa per Jurusan</h5>
            <canvas id="chartJurusan"></canvas>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Pengajuan per Bulan (6 Bulan Terakhir)</h5>
            <canvas id="chartBulanan"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Statistik Lowongan per Status</h5>
            <canvas id="chartLowongan"></canvas>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-3">
            <h5>Export PDF untuk Pembuatan Surat</h5>
            <div class="d-grid gap-2 d-md-flex">
                <a href="{{ route('admin.export.pdf', ['type' => 'pengajuan']) }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Export PDF Pengajuan
                </a>
                <a href="{{ route('admin.export.pdf', ['type' => 'siswa']) }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Export PDF Data Siswa
                </a>
                <a href="{{ route('admin.export.pdf', ['type' => 'dudi']) }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Export PDF Data DUDI
                </a>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartUsers'), {
    type: 'pie',
    data: {
        labels: ["Siswa", "DUDI"],
        datasets: [{
            data: [{{ $totalSiswa }}, {{ $totalDudi }}],
            backgroundColor: ['#3b82f6', '#10b981']
        }]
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
    }
});

new Chart(document.getElementById('chartVerifikasi'), {
    type: 'bar',
    data: {
        labels: ["Terverifikasi", "Belum Terverifikasi"],
        datasets: [{
            label: "DUDI",
            data: [{{ $dudiTerverifikasi }}, {{ $dudiBelumVerifikasi }}],
            backgroundColor: ['#22c55e', '#eab308']
        }]
    }
});

// Chart Jurusan
new Chart(document.getElementById('chartJurusan'), {
    type: 'bar',
    data: {
        labels: [@foreach($statistikJurusan as $stat) "{{ $stat->jurusan }}", @endforeach],
        datasets: [{
            label: "Jumlah Siswa",
            data: [@foreach($statistikJurusan as $stat) {{ $stat->total }}, @endforeach],
            backgroundColor: '#3b82f6'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Chart Bulanan
new Chart(document.getElementById('chartBulanan'), {
    type: 'line',
    data: {
        labels: [@foreach($statistikBulanan as $stat) "{{ date('M Y', strtotime($stat->bulan . '-01')) }}", @endforeach],
        datasets: [{
            label: "Pengajuan",
            data: [@foreach($statistikBulanan as $stat) {{ $stat->total }}, @endforeach],
            borderColor: '#8b5cf6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Chart Lowongan
new Chart(document.getElementById('chartLowongan'), {
    type: 'pie',
    data: {
        labels: [@foreach($statistikLowongan as $stat) "{{ ucfirst($stat->status) }}", @endforeach],
        datasets: [{
            data: [@foreach($statistikLowongan as $stat) {{ $stat->total }}, @endforeach],
            backgroundColor: ['#22c55e', '#eab308', '#ef4444', '#6b7280']
        }]
    }
});
</script>

@endsection

