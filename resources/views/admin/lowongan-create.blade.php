@extends('layouts.app')

@section('title','Tambah Lowongan PKL')

@section('content')
<h3>Tambah Lowongan PKL</h3>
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
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.lowongan.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">DUDI <span class="text-danger">*</span></label>
                <select name="dudi_id" class="form-select" required>
                    <option value="">Pilih DUDI</option>
                    @foreach($dudiList as $dudi)
                        <option value="{{ $dudi->id }}" {{ old('dudi_id') == $dudi->id ? 'selected' : '' }}>
                            {{ $dudi->name }} - {{ $dudi->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Posisi/Judul Lowongan <span class="text-danger">*</span></label>
                <input type="text" name="posisi" class="form-control" value="{{ old('posisi') }}" 
                       placeholder="Contoh: PKL Programmer" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Jurusan Dibutuhkan</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="RPL" id="jur_rpl">
                        <label class="form-check-label" for="jur_rpl">RPL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="TKJ" id="jur_tkj">
                        <label class="form-check-label" for="jur_tkj">TKJ</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="MM" id="jur_mm">
                        <label class="form-check-label" for="jur_mm">MM</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="AKL" id="jur_akl">
                        <label class="form-check-label" for="jur_akl">AKL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="jurusan_dibutuhkan[]" value="OTKP" id="jur_otkp">
                        <label class="form-check-label" for="jur_otkp">OTKP</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Skill Dibutuhkan</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="PHP" id="skill_php">
                        <label class="form-check-label" for="skill_php">PHP</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="Laravel" id="skill_laravel">
                        <label class="form-check-label" for="skill_laravel">Laravel</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="JavaScript" id="skill_js">
                        <label class="form-check-label" for="skill_js">JavaScript</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="MySQL" id="skill_mysql">
                        <label class="form-check-label" for="skill_mysql">MySQL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="HTML/CSS" id="skill_html">
                        <label class="form-check-label" for="skill_html">HTML/CSS</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_dibutuhkan[]" value="Bootstrap" id="skill_bootstrap">
                        <label class="form-check-label" for="skill_bootstrap">Bootstrap</label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kuota <span class="text-danger">*</span></label>
                    <input type="number" name="kuota" class="form-control" value="{{ old('kuota', 1) }}" 
                           min="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="penuh" {{ old('status') == 'penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="ditutup" {{ old('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.lowongan') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Lowongan</button>
            </div>
        </form>
    </div>
</div>

@endsection

