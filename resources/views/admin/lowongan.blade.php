@extends('layouts.app')

@section('title','Manajemen Lowongan PKL')

@section('content')
<h3>Manajemen Data PKL</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-3">
    <a href="{{ route('admin.lowongan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Lowongan Baru
    </a>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Perusahaan (DUDI)</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $l)
                    <tr>
                        <td>{{ $l->id }}</td>
                        <td>{{ $l->judul ?? $l->posisi ?? '-' }}</td>
                        <td>{{ $l->dudi->dudiProfile->nama_perusahaan ?? ($l->dudi->name ?? '-') }}</td>
                        <td>{{ $l->kuota ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $l->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ strtoupper($l->status ?? 'nonaktif') }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.lowongan.edit', $l->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.lowongan.delete', $l->id) }}" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data lowongan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

