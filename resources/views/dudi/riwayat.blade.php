@extends('layouts.app')

@section('title','Riwayat Siswa PKL')

@section('content')
<h3>Laporan Riwayat Siswa PKL</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($riwayat->count() > 0)
    @foreach($riwayat as $r)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5>{{ $r->siswaProfile->nama_lengkap ?? 'N/A' }}</h5>
                    <p class="text-muted mb-1">
                        <strong>Jurusan:</strong> {{ $r->siswaProfile->jurusan ?? 'N/A' }} | 
                        <strong>Kelas:</strong> {{ $r->siswaProfile->kelas ?? 'N/A' }}
                    </p>
                    <p class="text-muted mb-1">
                        <strong>Email:</strong> {{ $r->siswaProfile->user->email ?? 'N/A' }} | 
                        <strong>No. Telepon:</strong> {{ $r->siswaProfile->no_telepon ?? 'N/A' }}
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Tanggal Diterima:</strong> {{ $r->tanggal_diterima ? date('d F Y', strtotime($r->tanggal_diterima)) : 'N/A' }}
                    </p>
                </div>
                <span class="badge bg-success">DITERIMA</span>
            </div>

            @if($r->siswaProfile->skills)
            <div class="mb-3">
                <strong>Skills:</strong>
                <div>
                    @php
                        $skills = is_array($r->siswaProfile->skills ?? null) ? $r->siswaProfile->skills : (is_string($r->siswaProfile->skills ?? null) ? json_decode($r->siswaProfile->skills, true) : []);
                    @endphp
                    @foreach($skills as $skill)
                        <span class="badge bg-info me-1">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <hr>
            <h6>Berikan Feedback untuk Siswa</h6>
            <form method="POST" action="{{ route('dudi.feedback') }}">
                @csrf
                <input type="hidden" name="pengajuan_id" value="{{ $r->id }}">
                <input type="hidden" name="to_user_id" value="{{ $r->siswaProfile->user_id ?? '' }}">

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Rating (1-5) <span class="text-danger">*</span></label>
                        <select name="rating" class="form-select" required>
                            <option value="">Pilih Rating</option>
                            <option value="5">5 - Sangat Baik</option>
                            <option value="4">4 - Baik</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Sangat Kurang</option>
                        </select>
                    </div>

                    <div class="col-md-9 mb-3">
                        <label class="form-label">Komentar</label>
                        <textarea name="komentar" class="form-control" rows="2" 
                                  placeholder="Berikan komentar tentang kinerja siswa selama PKL..."></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Kirim Feedback</button>
            </form>
        </div>
    </div>
    @endforeach
@else
    <div class="alert alert-info">
        Belum ada riwayat siswa PKL yang diterima.
    </div>
@endif

@endsection
