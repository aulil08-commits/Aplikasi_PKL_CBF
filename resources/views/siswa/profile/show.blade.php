@extends('layouts.app')

@section('title','Profil Siswa')

@section('content')
<div class="container">

    <div class="card shadow-lg p-4" style="border-radius:15px;">

        <div class="text-center mb-4">

            @if(optional($profile)->foto)
                <img src="{{ asset('uploads/foto_siswa/' . $profile->foto) }}"
                     class="rounded-circle shadow mb-3"
                     style="width:130px;height:130px;object-fit:cover;">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(optional($profile)->nama_lengkap ?? 'Siswa') }}&background=0D6EFD&color=fff&size=120&rounded=true"
                     class="rounded-circle shadow mb-3">
            @endif

            <h4 class="fw-bold">{{ optional($profile)->nama_lengkap ?? '-' }}</h4>
            <p class="text-muted">
                {{ optional($profile)->jurusan ?? '-' }} • {{ optional($profile)->kelas ?? '-' }}
            </p>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-6 mb-3">
                <strong>NIS</strong>
                <p>{{ optional($profile)->nis ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>NISN</strong>
                <p>{{ optional($profile)->nisn ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Alamat</strong>
                <p>{{ optional($profile)->alamat ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>No Telepon</strong>
                <p>{{ optional($profile)->no_telepon ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Skill</strong><br>
                @forelse(optional($profile)->skills ?? [] as $s)
                    <span class="badge bg-primary me-1">{{ $s }}</span>
                @empty
                    <span class="text-muted">Belum diisi</span>
                @endforelse
            </div>

            <div class="col-md-6 mb-3">
                <strong>Minat</strong><br>
                @forelse(optional($profile)->minat ?? [] as $m)
                    <span class="badge bg-success me-1">{{ $m }}</span>
                @empty
                    <span class="text-muted">Belum diisi</span>
                @endforelse
            </div>

            <div class="col-md-12 mb-3">
                <strong>Portofolio</strong><br>
                @if(optional($profile)->portofolio_file)
                    <a href="{{ asset('portofolio/'.$profile->portofolio_file) }}" target="_blank"
                       class="btn btn-outline-info btn-sm">
                        Lihat Portofolio
                    </a>
                @else
                    <span class="text-muted">Belum ada</span>
                @endif
            </div>
        </div>

        <a href="{{ route('siswa.profile.edit') }}" class="btn btn-primary w-100">
            Edit Profil
        </a>

    </div>

</div>
@endsection
