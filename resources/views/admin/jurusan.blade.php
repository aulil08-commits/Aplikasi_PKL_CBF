@extends('layouts.app')

@section('title','Manajemen Jurusan')

@section('content')
<h3>Manajemen Jurusan</h3>
<hr>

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

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.jurusan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <label class="form-label">Nama Jurusan Baru</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: RPL, TKR, TSM" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Tambah Jurusan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Daftar Jurusan</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="60">#</th>
                    <th>Nama Jurusan</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurusan as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->nama }}</td>
                    <td>
                        <form action="{{ route('admin.jurusan.delete', $j->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus jurusan {{ $j->nama }}?')">
                            @csrf
                            <button class="btn btn-sm btn-danger w-100">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada jurusan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
