@extends('layouts.app')
@section('title','Lowongan PKL')

@section('content')
<h3>Lowongan PKL Saya</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-3">
    <a href="{{ route('dudi.lowongan.create') }}" class="btn btn-primary">
        + Tambah Lowongan
    </a>
</div>

<div class="card">
    <div class="card-body">

        @if($data->count() == 0)
            <p class="text-muted">Belum ada lowongan yang dibuat.</p>
        @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Kuota</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $l)
                    <tr>
                        <td>{{ $l->judul }}</td>
                        <td>{{ $l->kuota }}</td>
                        <td>
                            <span class="badge bg-success">{{ $l->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('dudi.lowongan.edit', $l->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('dudi.lowongan.delete', $l->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus lowongan ini?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif

    </div>
</div>

@endsection
