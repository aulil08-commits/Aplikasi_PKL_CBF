@extends('layouts.app')

@section('title','Verifikasi Akun DUDI')

@section('content')
<h3>Verifikasi Akun DUDI</h3>
<hr>

{{-- FLASH MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


@if($dudi->count() > 0)

{{-- FORM BULK VERIFIKASI --}}
<form action="{{ route('admin.verifikasi.dudi.bulk') }}" method="POST">
@csrf

<div class="mb-3">
    <input type="checkbox" id="checkAll">
    <label for="checkAll"><strong>Pilih Semua DUDI</strong></label>

    <button type="submit" class="btn btn-primary btn-sm ms-3"
        onclick="return confirm('Verifikasi semua DUDI yang dipilih?')">
        ✔ Verifikasi Terpilih
    </button>
</div>

@foreach($dudi as $d)

@php
    $jurusan = is_array($d->kriteria_jurusan)
        ? $d->kriteria_jurusan
        : json_decode($d->kriteria_jurusan ?? '[]', true);

    $skill = is_array($d->kriteria_skill)
        ? $d->kriteria_skill
        : json_decode($d->kriteria_skill ?? '[]', true);

    $tools = is_array($d->tools)
        ? $d->tools
        : json_decode($d->tools ?? '[]', true);
@endphp

<div class="card mb-3">
    <div class="card-body">

        {{-- CHECKLIST --}}
        <div class="form-check mb-2">
            <input class="form-check-input dudi-check"
                type="checkbox"
                name="dudi_ids[]"
                value="{{ $d->user_id }}"
                id="dudi{{ $d->user_id }}">
            <label class="form-check-label" for="dudi{{ $d->user_id }}">
                Pilih DUDI ini
            </label>
        </div>

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5>{{ $d->nama_perusahaan ?? 'N/A' }}</h5>

                <p class="text-muted mb-1">
                    <strong>Bidang Kerja:</strong> {{ $d->bidang_kerja ?? '-' }}
                </p>

                <p class="text-muted mb-1">
                    <strong>Alamat:</strong> {{ $d->alamat ?? '-' }}
                </p>

                <p class="text-muted mb-1">
                    <strong>Kontak:</strong> {{ $d->kontak ?? '-' }}
                </p>

                @if($d->deskripsi)
                <p class="text-muted mb-0">
                    <strong>Deskripsi:</strong> {{ $d->deskripsi }}
                </p>
                @endif
            </div>

            <span class="badge 
                {{ $d->status_verifikasi=='verified' ? 'bg-success' : ($d->status_verifikasi=='rejected' ? 'bg-danger' : 'bg-warning') }}">
                {{ strtoupper($d->status_verifikasi ?? 'PENDING') }}
            </span>
        </div>

        {{-- KRITERIA --}}
        @if(!empty($jurusan))
        <div class="mb-2">
            <strong>Kriteria Jurusan:</strong><br>
            @foreach($jurusan as $j)
                <span class="badge bg-info me-1">{{ $j }}</span>
            @endforeach
        </div>
        @endif

        @if(!empty($skill))
        <div class="mb-2">
            <strong>Skill Dibutuhkan:</strong><br>
            @foreach($skill as $s)
                <span class="badge bg-secondary me-1">{{ $s }}</span>
            @endforeach
        </div>
        @endif

        @if(!empty($tools))
        <div class="mb-2">
            <strong>Tools / Software:</strong><br>
            @foreach($tools as $t)
                <span class="badge bg-dark me-1">{{ $t }}</span>
            @endforeach
        </div>
        @endif

        {{-- TOMBOL AKSI SATUAN --}}
        <div class="mt-3">
            <form method="POST" action="{{ route('admin.verifikasi.approve', $d->user_id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success btn-sm"
                    onclick="return confirm('Verifikasi akun DUDI {{ $d->nama_perusahaan }} ?')">
                    ✓ Verifikasi DUDI
                </button>
            </form>

            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                data-bs-target="#rejectModal{{ $d->user_id }}">
                ❌ Tolak
            </button>
        </div>
    </div>
</div>

{{-- MODAL TOLAK --}}
<div class="modal fade" id="rejectModal{{ $d->user_id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.verifikasi.reject', $d->user_id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak DUDI {{ $d->nama_perusahaan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Alasan Penolakan</label>
                    <textarea class="form-control" name="alasan_penolakan" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endforeach
</form>

@else
<div class="alert alert-info">
    Tidak ada akun DUDI yang menunggu verifikasi.
</div>
@endif

<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Kembali</a>

<script>
document.getElementById('checkAll')?.addEventListener('change', function () {
    document.querySelectorAll('.dudi-check').forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
