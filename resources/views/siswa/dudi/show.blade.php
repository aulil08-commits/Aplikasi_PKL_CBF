@extends('layouts.app')

@section('title','Detail DUDI')

@section('content')
<div class="container">

    <a href="{{ route('siswa.dudi.list') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card p-4 shadow">

        <div class="row">
            <div class="col-md-4 text-center">
                @if($dudi->dudiProfile->logo)
                    <img src="{{ asset($dudi->dudiProfile->logo) }}" 
                         style="width:150px;object-fit:contain" class="mb-3">
                @else
                    <div class="bg-light p-4 rounded">No Logo</div>
                @endif
            </div>

            <div class="col-md-8">
                <h3>{{ $dudi->dudiProfile->nama_perusahaan }}</h3>
                <p class="text-muted">{{ $dudi->dudiProfile->bidang_kerja }}</p>

                <p><strong>Alamat:</strong><br>{{ $dudi->dudiProfile->alamat }}</p>
                <p><strong>Kontak:</strong> {{ $dudi->dudiProfile->kontak }}</p>

                <p><strong>Deskripsi:</strong><br>
                   {{ $dudi->dudiProfile->deskripsi ?? '-' }}
                </p>
            </div>
        </div>

    </div>

    <hr>

    {{-- ======================== --}}
    {{-- DAFTAR LOWONGAN DUDI --}}
    {{-- ======================== --}}
    <h4 class="mt-4">Lowongan dari DUDI ini</h4>

    @if($lowongan->count() > 0)
        <div class="row">
            @foreach($lowongan as $l)
            <div class="col-md-6 mb-3">
                <div class="card p-3 shadow">

                    <h5>{{ $l->posisi }}</h5>
                    <p class="text-muted">{{ $l->deskripsi }}</p>

                    <strong>Jurusan Dibutuhkan:</strong>
                    <p>
                        @foreach($l->jurusan_dibutuhkan as $j)
                            <span class="badge bg-info">{{ $j }}</span>
                        @endforeach
                    </p>

                    <a href="{{ route('siswa.lowongan.show', $l->id) }}"
                       class="btn btn-success w-100">Lihat Lowongan</a>

                </div>
            </div>
            @endforeach
        </div>

    @else
        <div class="alert alert-warning mt-3">
            Belum ada lowongan dari perusahaan ini.
        </div>
    @endif

</div>
@endsection
