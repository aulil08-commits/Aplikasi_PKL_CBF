@extends('layouts.app')

@section('title','Detail Lowongan')

@section('content')
<div class="container">
    <h3 class="mb-3">Detail Lowongan: {{ $lowongan->posisi }}</h3>

    @php $dudi = $lowongan->dudi; $profile = $dudi->dudiProfile ?? null; @endphp

    <div class="card shadow p-3">
        <div class="row">
            <div class="col-md-8">
                <h4>{{ $profile->nama_perusahaan ?? $dudi->name ?? 'DUDI' }}</h4>
                <p class="text-muted mb-1">{{ $profile->bidang_kerja ?? '' }}</p>

                <h6 class="mt-3">Deskripsi Lowongan</h6>
                <p>{{ $lowongan->deskripsi ?? '-' }}</p>

                <h6>Kriteria</h6>
                <div class="mb-2">
                    <strong>Jurusan:</strong>
                    @if(is_array($lowongan->jurusan_dibutuhkan) && count($lowongan->jurusan_dibutuhkan))
                        @foreach($lowongan->jurusan_dibutuhkan as $j)
                            <span class="badge bg-info me-1">{{ $j }}</span>
                        @endforeach
                    @else
                        <span class="text-muted">Semua jurusan</span>
                    @endif
                </div>

                <div class="mb-2">
                    <strong>Skill:</strong>
                    @if(is_array($lowongan->skill_dibutuhkan) && count($lowongan->skill_dibutuhkan))
                        @foreach($lowongan->skill_dibutuhkan as $s)
                            <span class="badge bg-secondary me-1">{{ $s }}</span>
                        @endforeach
                    @else
                        <span class="text-muted">Tidak spesifik</span>
                    @endif
                </div>

                <div class="mt-3">
                    <form id="ajukanForm" action="{{ route('pengajuan.ajukan', $lowongan->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success" onclick="return confirm('Ajukan PKL ke lowongan ini?')"><i class="bi bi-send"></i> Ajukan Sekarang</button>
                        <a href="{{ route('siswa.lowongan.list') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                @if($profile && $profile->logo)
                    <img src="{{ asset($profile->logo) }}" class="img-fluid rounded mb-3" alt="logo">
                @endif

                <div class="card p-2">
                    <p class="mb-1"><strong>Perusahaan:</strong> {{ $profile->nama_perusahaan ?? $dudi->name }}</p>
                    <p class="mb-1"><strong>Alamat:</strong> {{ $profile->alamat ?? '-' }}</p>
                    <p class="mb-1"><strong>Kontak:</strong> {{ $profile->kontak ?? '-' }}</p>
                    <p class="mb-1"><strong>Kuota:</strong> {{ $lowongan->kuota ?? 1 }}</p>
                </div>

                @if($profile && $profile->google_maps)
                    <div class="mt-3">
                        <h6>Lokasi (Maps)</h6>
                        <div style="height:180px;">
                            <iframe src="{{ $profile->google_maps }}" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
