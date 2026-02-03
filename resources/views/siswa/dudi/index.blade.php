@extends('layouts.app')

@section('title','Daftar DUDI')

@section('content')
<div class="container">
    <h3 class="mb-3">Daftar Perusahaan / DUDI</h3>

    <div class="row">
        @forelse($dudi as $d)
        <div class="col-md-4 mb-3">
            <div class="card shadow p-3 h-100">

                <div class="text-center">
                    @if($d->dudiProfile->logo)
                        <img src="{{ asset($d->dudiProfile->logo) }}" 
                             style="height:80px;object-fit:contain" class="mb-2">
                    @else
                        <div class="bg-light p-3 rounded">No Logo</div>
                    @endif
                </div>

                <h5 class="mt-2">{{ $d->dudiProfile->nama_perusahaan }}</h5>
                <p class="text-muted">{{ $d->dudiProfile->bidang_kerja }}</p>

                <p><strong>Alamat:</strong><br>{{ $d->dudiProfile->alamat }}</p>

                <a href="{{ route('siswa.dudi.show', $d->id) }}"
                   class="btn btn-primary w-100">
                   Lihat Detail
                </a>

            </div>
        </div>
        @empty
        <div class="alert alert-info">Belum ada DUDI terverifikasi.</div>
        @endforelse
    </div>
</div>
@endsection
