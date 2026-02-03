@extends('layouts.app')
@section('title','Edit User')
@section('content')
<h3>Edit User</h3><hr>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
    @csrf
    <div class="row mb-2">
        <div class="col-md-6"><label>Nama</label><input name="name" class="form-control" value="{{ old('name',$user->name) }}"></div>
        <div class="col-md-6"><label>Email</label><input name="email" class="form-control" value="{{ old('email',$user->email) }}"></div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6"><label>Password (kosongkan jika tidak diubah)</label><input name="password" class="form-control" type="password"></div>
        <div class="col-md-6"><label>Role</label>
            <select name="role" class="form-select">
                <option value="siswa" {{ $user->role=='siswa'?'selected':'' }}>Siswa</option>
                <option value="dudi" {{ $user->role=='dudi'?'selected':'' }}>DUDI</option>
                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            </select>
        </div>
    </div>
    <div class="d-flex justify-content-between">
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
</div></div>
@endsection
