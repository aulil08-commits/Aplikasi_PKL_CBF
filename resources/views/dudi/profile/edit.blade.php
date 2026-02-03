@extends('layouts.app')
@section('title','Edit Profil DUDI')
@section('content')
<div class="container">
    <h3>Edit Profil Perusahaan (DUDI)</h3>
    <form action="{{ route('dudi.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        <div class="card p-3">

            <h5>A. Data Perusahaan</h5>
            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Nama Perusahaan</label>
                    <input name="nama_perusahaan" class="form-control" required value="{{ old('nama_perusahaan', $profile->nama_perusahaan) }}">
                </div>
                <div class="col-md-6">
                    <label>Bidang Kerja</label>
                    <input name="bidang_kerja" class="form-control" required value="{{ old('bidang_kerja', $profile->bidang_kerja) }}">
                </div>
            </div>

            <div class="mb-2">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ old('alamat', $profile->alamat) }}</textarea>
            </div>

            <div class="row mb-2">
                <div class="col-md-12">
                    <label>Kontak (WhatsApp/Telp)</label>
                    <input name="kontak" class="form-control" value="{{ old('kontak', $profile->kontak) }}">
                </div>
            </div>

            <div class="mb-2">
                <label>Deskripsi Perusahaan</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $profile->deskripsi) }}</textarea>
            </div>

            <hr>
            <h5>B. Kriteria Siswa PKL</h5>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Jurusan yang Diterima</label><br>
                    @php 
                        // Ambil dari data yang sudah dinormalisasi controller
                        $selectedJurusan = is_array($profile->kriteria_jurusan) ? $profile->kriteria_jurusan : [];
                    @endphp

                    @foreach(['RPL','TSM','TKR','TBKR','DKV'] as $j)
                        <label class="me-3">
                            <input type="checkbox" class="jurusan-checkbox"
                                   name="kriteria_jurusan[]"
                                   value="{{ $j }}"
                                   {{ in_array($j, $selectedJurusan) ? 'checked' : '' }}>
                            {{ $j }}
                        </label>
                    @endforeach
                </div>

                <div class="col-md-6">
                    <label>Skill yang Dibutuhkan</label><br>
                    <div id="skill-container">
                        {{-- Akan diisi otomatis oleh JavaScript --}}
                    </div>
                </div>
            </div>

            <hr>
            <h5>C. Tools / Software (Gunakan koma sebagai pemisah)</h5>
            @php
                $toolsValue = is_array($profile->tools) ? implode(', ', $profile->tools) : '';
            @endphp
            <input type="text" name="tools" class="form-control" value="{{ old('tools', $toolsValue) }}" placeholder="Contoh: VS Code, Figma, XAMPP">

            <hr>
            <h5>D. Logo Perusahaan</h5>
            <input type="file" name="logo" class="form-control mb-2">
            @if($profile->logo)
                <div class="mb-2">
                    <img src="{{ asset($profile->logo) }}" style="max-width:150px" class="img-thumbnail">
                </div>
            @endif

            <div class="mt-3">
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan Profil</button>
            </div>
        </div>
    </form>
</div>

<script>
    const skillMap = {
        "RPL": ["PHP","Laravel","JavaScript","MySQL","Figma"],
        "TSM": ["Tune Up", "Teknik Mesin"],
        "TKR": ["Tune Up","Teknik Mesin","Body Repair"],
        "TBKR": ["Body Repair"],
        "DKV": ["Photoshop", "Illustrator", "CorelDraw"]
    };

    // Ambil data skill lama dari PHP ke JS
    const oldSkills = @json(is_array($profile->kriteria_skill) ? $profile->kriteria_skill : []);

    function updateSkill() {
        const selectedMajors = [...document.querySelectorAll('.jurusan-checkbox:checked')]
            .map(j => j.value);

        let availableSkills = [];
        selectedMajors.forEach(j => {
            if (skillMap[j]) {
                availableSkills = [...new Set([...availableSkills, ...skillMap[j]])];
            }
        });

        const container = document.getElementById("skill-container");
        container.innerHTML = "";

        availableSkills.forEach(skill => {
            const isChecked = oldSkills.includes(skill) ? 'checked' : '';
            container.innerHTML += `
                <label class="me-2">
                    <input type="checkbox" name="kriteria_skill[]" value="${skill}" ${isChecked}>
                    ${skill}
                </label>
            `;
        });
    }

    document.querySelectorAll('.jurusan-checkbox').forEach(el => {
        el.addEventListener('change', updateSkill);
    });

    // Jalankan saat halaman load
    updateSkill();
</script>
@endsection