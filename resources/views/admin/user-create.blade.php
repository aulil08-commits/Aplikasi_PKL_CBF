@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h3>Tambah User Baru</h3>
<hr>

<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <label>Nama</label>
    <input type="text" name="name" class="form-control" required>

    <label class="mt-2">Email</label>
    <input type="email" name="email" class="form-control" required>

    <label class="mt-2">Password</label>
    <input type="password" name="password" class="form-control" required>

    <label class="mt-2">Role</label>
    <select name="role" class="form-select" required>
        <option value="siswa">Siswa</option>
        <option value="dudi">DUDI</option>
        <option value="admin">Admin</option>
    </select>

    <button class="btn btn-primary mt-3">Simpan</button>
</form>
@endsection
