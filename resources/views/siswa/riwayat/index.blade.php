@extends('layouts.app')

@section('title','Riwayat Pengajuan PKL')

@section('content')
<h3 class="mb-3">Riwayat Pengajuan PKL</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($riwayat->count() > 0)

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Lowongan</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Diterima</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($riwayat as $i => $r)
                @php
                    $low = $r->lowongan;
                    $dudi = $low->dudi->dudiProfile ?? null;
                @endphp

                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>

                    <td>
                        <strong>{{ $low->posisi ?? 'Lowongan PKL' }}</strong><br>
                        <small class="text-muted">{{ $dudi->nama_perusahaan ?? $low->dudi->name }}</small>
                    </td>

                    <td class="text-center">
                        {{ date('d/m/Y H:i', strtotime($r->tanggal_pengajuan)) }}
                    </td>

                    <td class="text-center">
                        @if($r->status == 'diterima')
                            <span class="badge bg-success">DITERIMA</span>
                        @elseif($r->status == 'ditolak')
                            <span class="badge bg-danger">DITOLAK</span>
                        @else
                            <span class="badge bg-warning text-dark">PENDING</span>
                        @endif
                    </td>

                    <td class="text-center">
                        {{ $r->tanggal_diterima ? date('d/m/Y', strtotime($r->tanggal_diterima)) : '-' }}
                    </td>

                    <td class="text-center">
                        <button class="btn btn-info btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModal{{ $r->id }}">
                            Detail
                        </button>
                    </td>
                </tr>

                {{-- ====================== --}}
                {{--      MODAL DETAIL      --}}
                {{-- ====================== --}}
                <div class="modal fade" id="detailModal{{ $r->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Detail Pengajuan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p><strong>Posisi:</strong> {{ $low->posisi ?? '-' }}</p>
                                <p><strong>Perusahaan:</strong> {{ $dudi->nama_perusahaan ?? $low->dudi->name }}</p>

                                <p><strong>Status:</strong>
                                    @if($r->status == 'diterima')
                                        <span class="badge bg-success">DITERIMA</span>
                                    @elseif($r->status == 'ditolak')
                                        <span class="badge bg-danger">DITOLAK</span>
                                    @else
                                        <span class="badge bg-warning text-dark">PENDING</span>
                                    @endif
                                </p>

                                <p><strong>Tanggal Pengajuan:</strong> {{ date('d/m/Y H:i', strtotime($r->tanggal_pengajuan)) }}</p>

                                @if($r->tanggal_diterima)
                                    <p><strong>Tanggal Diterima:</strong> {{ date('d/m/Y H:i', strtotime($r->tanggal_diterima)) }}</p>
                                @endif

                                @if($r->catatan_siswa)
                                    <p><strong>Catatan Anda:</strong> {{ $r->catatan_siswa }}</p>
                                @endif

                                @if($r->catatan_dudi)
                                    <p><strong>Catatan DUDI:</strong> {{ $r->catatan_dudi }}</p>
                                @endif
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

@else
<div class="alert alert-info">
    Anda belum memiliki riwayat pengajuan PKL.
</div>
@endif

<div class="mt-3">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
</div>

@endsection
