@extends('layouts.app')

@section('title', 'Edit Profil Siswa')

@section('content')

<div class="container">

    <h3 class="mb-4">Edit Profil Siswa</h3>

    <!-- FORM UPDATE PROFIL (HARUS PUT) -->
    <form action="{{ route('siswa.profile.update') }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT') <!-- INI WAJIB -->

        <div class="card shadow-lg p-4">

            <h5 class="fw-bold mb-3">A. Informasi Dasar</h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" 
                        value="{{ old('nama_lengkap', $profile->nama_lengkap ?? '') }}" 
                        class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>NIS</label>
                    <input type="text" name="nis" 
                        value="{{ old('nis', $profile->nis ?? '') }}" 
                        class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label>NISN</label>
                    <input type="text" name="nisn" 
                        value="{{ old('nisn', $profile->nisn ?? '') }}" 
                        class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Jurusan</label>
                    <select name="jurusan" id="jurusan" class="form-control">
                        <option value="RPL"  {{ $profile->jurusan=='RPL' ? 'selected' : '' }}>RPL</option>
                        <option value="TKR"  {{ $profile->jurusan=='TKR' ? 'selected' : '' }}>TKR</option>
                        <option value="TSM"  {{ $profile->jurusan=='TSM' ? 'selected' : '' }}>TSM</option>
                        <option value="TBKR" {{ $profile->jurusan=='TBKR' ? 'selected' : '' }}>TBKR</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Kelas</label>
                    <input type="text" name="kelas" 
                        value="{{ old('kelas', $profile->kelas ?? '') }}" 
                        class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" 
                        value="{{ old('no_telepon', $profile->no_telepon ?? '') }}" 
                        class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control">{{ old('alamat', $profile->alamat ?? '') }}</textarea>
                </div>

            </div>

            <hr>

            <h5 class="fw-bold mb-3">B. Skill</h5>
            <div id="skill-container" class="row"></div>

            <hr>

            <h5 class="fw-bold mb-3">C. Minat Kerja</h5>
            <div id="minat-container" class="row"></div>

            <hr>

            <h5 class="fw-bold mb-3">D. Foto Profil</h5>

            <input type="file" name="foto" class="form-control mb-3" accept="image/*">

            @if ($profile->foto)
                <div class="mb-3">
                    <img src="{{ asset('uploads/foto_siswa/' . $profile->foto) }}" 
                        style="width: 120px; height:120px; object-fit: cover; border-radius: 10px;">
                </div>
            @endif

            <h5 class="fw-bold mb-3">E. Portofolio (Opsional)</h5>

            <input type="file" name="portofolio" class="form-control mb-3">

            @if (!empty($profile->portofolio_file))
                <a href="{{ asset('portofolio/' . $profile->portofolio_file) }}"
                   target="_blank"
                   class="btn btn-outline-info mb-3">
                   Lihat Portofolio
                </a>
            @endif

            <button class="btn btn-primary w-100">Simpan Perubahan</button>

        </div>
    </form>
</div>

<script>

// === DATA SKILLS PER JURUSAN ===
const skills = {
    "RPL": ["HTML","CSS","JavaScript","PHP","Laravel","Java","MySQL","Figma"],
    "TKR": ["Tune Up","EFI Mobil","Rem","Transmisi","Diesel","OBD Scanner","Starter"],
    "TSM": ["Tune Up Motor","EFI Motor","CVT","Karburator","Starter Motor","Sistem Pengisian"],
    "TBKR": ["Body Repair","Pengecatan Mobil","Polishing","Las MIG","Spot Welding","Detailing"]
};

// === DATA MINAT PER JURUSAN ===
const minat = {
    "RPL": ["Software Development","IT Support","Designer","Networking","Multimedia"],
    "TKR": ["Mekanik Mobil","Teknisi EFI","Diagnostik OBD","Service Advisor"],
    "TSM": ["Mekanik Motor","EFI Motor","CVT Specialist","Bengkel Resmi"],
    "TBKR": ["Body Repair","Painter","Panel Beating","Auto Detailing"]
};

// LOAD DATA EXISTING
let selectedSkills = @json($profile->skills ?? []);
let selectedMinat  = @json($profile->minat ?? []);

function loadSkills(jurusan) {
    let box = document.getElementById('skill-container');
    box.innerHTML = "";
    (skills[jurusan] || []).forEach(s => {
        box.innerHTML += `
            <div class="col-md-4 mb-2">
                <input type="checkbox" name="skills[]" value="${s}" ${selectedSkills.includes(s) ? 'checked' : ''}> ${s}
            </div>`;
    });
}

function loadMinat(jurusan) {
    let box = document.getElementById('minat-container');
    box.innerHTML = "";
    (minat[jurusan] || []).forEach(m => {
        box.innerHTML += `
            <div class="col-md-4 mb-2">
                <input type="checkbox" name="minat[]" value="${m}" ${selectedMinat.includes(m) ? 'checked' : ''}> ${m}
            </div>`;
    });
}

let jurusanAwal = document.getElementById('jurusan').value;
loadSkills(jurusanAwal);
loadMinat(jurusanAwal);

document.getElementById('jurusan').addEventListener('change', function () {
    selectedSkills = [];
    selectedMinat = [];
    loadSkills(this.value);
    loadMinat(this.value);
});

</script>

@endsection
