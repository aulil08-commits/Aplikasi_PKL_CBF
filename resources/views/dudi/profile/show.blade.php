@extends('layouts.app')
@section('title','Profil Perusahaan')

@section('content')
<div class="container">
    <div class="card p-4">
        <div class="row">
            <div class="col-md-3 text-center">
                @if($profile->logo)
                    <img src="{{ asset($profile->logo) }}" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 150px;">
                        <span class="text-muted">Tanpa Logo</span>
                    </div>
                @endif
            </div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="fw-bold">{{ $profile->nama_perusahaan }}</h2>
                        <span class="badge {{ $profile->status_verifikasi == 'verified' ? 'bg-success' : ($profile->status_verifikasi == 'rejected' ? 'bg-danger' : 'bg-warning') }} mb-3">
                            Status: {{ strtoupper($profile->status_verifikasi ?? 'PENDING') }}
                        </span>
                    </div>
                    <a href="{{ route('dudi.profile.edit') }}" class="btn btn-outline-warning">Edit Profil</a>
                </div>

                <table class="table table-borderless mt-2">
                    <tr>
                        <th width="150">Bidang Kerja</th>
                        <td>: {{ $profile->bidang_kerja }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $profile->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Kontak</th>
                        <td>: {{ $profile->kontak ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <h5>Kriteria Siswa PKL</h5>
                <div class="mb-3">
                    <strong>Jurusan:</strong><br>
                    @forelse($profile->kriteria_jurusan ?? [] as $j)
                        <span class="badge bg-info text-dark me-1">{{ $j }}</span>
                    @empty
                        <span class="text-muted">-</span>
                    @endforelse
                </div>

                <div class="mb-3">
                    <strong>Skill yang Dibutuhkan:</strong><br>
                    @forelse($profile->kriteria_skill ?? [] as $s)
                        <span class="badge bg-secondary me-1">{{ $s }}</span>
                    @empty
                        <span class="text-muted">-</span>
                    @endforelse
                </div>
            </div>

            <div class="col-md-6">
                <h5>Tools & Deskripsi</h5>
                <div class="mb-3">
                    <strong>Tools / Software:</strong><br>
                    @forelse($profile->tools ?? [] as $t)
                        <span class="badge bg-dark me-1">{{ $t }}</span>
                    @empty
                        <span class="text-muted">-</span>
                    @endforelse
                </div>

                <div class="mb-3">
                    <strong>Deskripsi:</strong><br>
                    <p class="text-justify">{{ $profile->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4 border-top pt-3">
            <a href="{{ url('/dudi/dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection