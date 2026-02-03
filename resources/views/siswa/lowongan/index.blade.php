@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2>Lowongan PKL & Rekomendasi (CBF)</h2>
    
    <div class="alert alert-success">
        <strong>Rekomendasi Aktif!</strong> Daftar lowongan di bawah sudah diberi "skor kecocokan" berdasarkan jurusan, skill, dan minat Anda. **Urutkan dari skor tertinggi.**
    </div>

    {{-- =============================================== --}}
    {{-- FORM PENCARIAN MANUAL --}}
    {{-- =============================================== --}}
    <div class="card mb-4 shadow">
        <div class="card-body">
            <h4>Pencarian Manual DUDI</h4>
            {{-- Aksi form menargetkan Route yang sudah diperbaiki --}}
            <form action="{{ route('siswa.lowongan.list') }}" method="GET" class="row g-3"> 
                <div class="col-md-5">
                    <label for="jurusan" class="form-label">Filter Jurusan</label>
                    {{-- Asumsi Anda memiliki daftar jurusan untuk dropdown --}}
                    <select name="jurusan" id="jurusan" class="form-select">
                        <option value="">Semua Jurusan</option>
                        {{-- Tambahkan loop untuk jurusan di sini jika ada $masterJurusan --}}
                        <option value="RPL" {{ request('jurusan') == 'RPL' ? 'selected' : '' }}>RPL</option>
                        <option value="TKR" {{ request('jurusan') == 'TKR' ? 'selected' : '' }}>TKR</option>
                        {{-- ... dll --}}
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="status" class="form-label">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="aktif" {{ request('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="penuh" {{ request('status') == 'penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="">Semua Status</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </form>
        </div>
    </div>
    
    {{-- =============================================== --}}
    {{-- DAFTAR LOWONGAN --}}
    {{-- =============================================== --}}
    
    @if($lowongans->count() > 0)
        <div class="row">
            @foreach($lowongans as $lowongan)
            <div class="col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title">{{ $lowongan->dudi->dudiProfile->nama_perusahaan ?? 'DUDI N/A' }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ $lowongan->posisi ?? 'Posisi Tidak Didefinisikan' }}</h6>
                            </div>
                            <span class="badge bg-primary fs-6">
                                {{ $lowongan->score ?? 'N/A' }}%
                            </span>
                        </div>

                        <p class="card-text text-sm mt-3">
                            {{ Str::limit($lowongan->deskripsi, 100) }}
                        </p>
                        
                        <p class="mb-1">
                            @foreach($lowongan->jurusan_dibutuhkan ?? [] as $jurusan)
                                <span class="badge bg-secondary">{{ $jurusan }}</span>
                            @endforeach
                        </p>

                        <ul class="list-unstyled text-sm mt-2">
                            @if($lowongan->matchDetails ?? false)
                                @foreach($lowongan->matchDetails as $detail)
                                    <li><i class="fas fa-check text-success me-1"></i> {{ $detail }}</li>
                                @endforeach
                            @endif
                        </ul>

                        <a href="{{ route('siswa.lowongan.show', $lowongan->id) }}" class="btn btn-sm btn-info mt-3 text-white">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center mt-3">
            Tidak ada lowongan yang ditemukan sesuai filter.
        </div>
    @endif

</div>
@endsection