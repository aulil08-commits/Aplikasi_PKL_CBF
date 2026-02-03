@extends('layouts.app')
@section('title','Edit Lowongan PKL')

@section('content')
<h3>Edit Lowongan PKL</h3>
<hr>

<form action="{{ route('dudi.lowongan.update', $lowongan->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Judul Lowongan</label>
        <input type="text" name="judul" class="form-control" value="{{ $lowongan->judul }}" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi Singkat</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ $lowongan->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
        <label>Kuota</label>
        <input type="number" name="kuota" class="form-control" value="{{ $lowongan->kuota }}" required>
    </div>

    <div class="mb-3">
        <label>Jurusan Dibutuhkan</label><br>
        @foreach(['RPL','TSM','TKR','TBKR'] as $j)
            <label class="me-2">
                <input type="checkbox" name="jurusan_dibutuhkan[]" value="{{ $j }}"
                {{ in_array($j, $lowongan->jurusan_dibutuhkan ?? []) ? 'checked' : '' }}>
                {{ $j }}
            </label>
        @endforeach
    </div>

    <div class="mb-3">
        <label>Skill Dibutuhkan</label><br>
        @foreach(['PHP','Laravel','JavaScript','MySQL','Figma','Teknik Mesin'] as $s)
            <label class="me-2">
                <input type="checkbox" name="skill_dibutuhkan[]" value="{{ $s }}"
                {{ in_array($s, $lowongan->skill_dibutuhkan ?? []) ? 'checked' : '' }}>
                {{ $s }}
            </label>
        @endforeach
    </div>

    <button class="btn btn-primary w-100">Update Lowongan</button>
</form>

@endsection
