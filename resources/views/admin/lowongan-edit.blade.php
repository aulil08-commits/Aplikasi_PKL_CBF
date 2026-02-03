@extends('layouts.app')

@section('title','Edit Lowongan PKL')

@section('content')
<h3>Edit Lowongan PKL</h3>
<hr>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.lowongan.update', $lowongan->id) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">DUDI <span class="text-danger">*</span></label>
                <select name="dudi_id" class="form-select" required>
                    <option value="">Pilih DUDI</option>
                    @foreach($dudiList as $dudi)
                        <option value="{{ $dudi->id }}" {{ $lowongan->dudi_id == $dudi->id ? 'selected' : '' }}>
                            {{ $dudi->name }} - {{ $dudi->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Posisi/Judul Lowongan <span class="text-danger">*</span></label>
                <input type="text" name="posisi" class="form-control" value="{{ old('posisi', $lowongan->posisi ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $lowongan->deskripsi ?? '') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Jurusan Dibutuhkan</label>
                    @php
                        $jurusanSelected = is_array($lowongan->jurusan_dibutuhkan) ? $lowongan->jurusan_dibutuhkan : [];
                    @endphp
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="RPL" id="jur_rpl_edit"
                               {{ in_array('RPL', $jurusanSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="jur_rpl_edit">RPL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="TKJ" id="jur_tkj_edit"
                               {{ in_array('TKJ', $jurusanSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="jur_tkj_edit">TKJ</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="MM" id="jur_mm_edit"
                               {{ in_array('MM', $jurusanSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="jur_mm_edit">MM</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="AKL" id="jur_akl_edit"
                               {{ in_array('AKL', $jurusanSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="jur_akl_edit">AKL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="OTKP" id="jur_otkp_edit"
                               {{ in_array('OTKP', $jurusanSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="jur_otkp_edit">OTKP</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Skill Dibutuhkan</label>
                    @php
                        $skillSelected = is_array($lowongan->skill_dibutuhkan) ? $lowongan->skill_dibutuhkan : [];
                    @endphp
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="PHP" id="skill_php_edit"
                               {{ in_array('PHP', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_php_edit">PHP</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="Laravel" id="skill_laravel_edit"
                               {{ in_array('Laravel', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_laravel_edit">Laravel</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="JavaScript" id="skill_js_edit"
                               {{ in_array('JavaScript', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_js_edit">JavaScript</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="MySQL" id="skill_mysql_edit"
                               {{ in_array('MySQL', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_mysql_edit">MySQL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="HTML/CSS" id="skill_html_edit"
                               {{ in_array('HTML/CSS', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_html_edit">HTML/CSS</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="Bootstrap" id="skill_bootstrap_edit"
                               {{ in_array('Bootstrap', $skillSelected) ? 'checked' : '' }}>
                        <label class="form-check-label" for="skill_bootstrap_edit">Bootstrap</label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kuota <span class="text-danger">*</span></label>
                    <input type="number" name="kuota" class="form-control" value="{{ old('kuota', $lowongan->kuota ?? 1) }}" 
                           min="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ ($lowongan->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="penuh" {{ ($lowongan->status ?? '') == 'penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="ditutup" {{ ($lowongan->status ?? '') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.lowongan') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Lowongan</button>
            </div>
        </form>
    </div>
</div>

@endsection

