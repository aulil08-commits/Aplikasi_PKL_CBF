@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card p-4 shadow-sm">
        <h3>Buat Lowongan PKL Baru</h3>
        <hr>
        <form action="{{ route('dudi.lowongan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="fw-bold">Posisi Pekerjaan</label>
                <input type="text" name="posisi" class="form-control" placeholder="Contoh: Mekanik Mesin" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Tanggal Buka</label>
                    <input type="date" name="tanggal_buka" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Tanggal Tutup</label>
                    <input type="date" name="tanggal_tutup" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Kuota Siswa</label>
                <input type="number" name="kuota" class="form-control" value="1" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold">Jurusan Dibutuhkan</label><br>
                    @foreach($masterJurusan ?? ['RPL','TSM','TKR','TBKR'] as $j)
                        <label class="me-2"><input type="checkbox" name="jurusan_dibutuhkan[]" value="{{ $j }}"> {{ $j }}</label>
                    @endforeach
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Skill Dibutuhkan</label><br>
                    @foreach($masterSkill ?? ['PHP','Laravel','JavaScript'] as $s)
                        <label class="me-2"><input type="checkbox" name="skill_dibutuhkan[]" value="{{ $s }}"> {{ $s }}</label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Terbitkan Lowongan</button>
        </form>
    </div>
</div>
@endsection