@extends('layouts.app') 

@section('title','Manajemen Pengguna')

@section('content')
<h3>Manajemen Data Pengguna</h3>
<hr>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="d-flex mb-3 gap-2">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        Tambah User Baru
    </a>

    <form method="GET" action="{{ route('admin.users') }}" class="d-flex">
        <select name="role" class="form-select" onchange="this.form.submit()">
            <option value="all"   {{ $role=='all'?'selected':'' }}>Semua</option>
            <option value="siswa" {{ $role=='siswa'?'selected':'' }}>Siswa</option>
            <option value="dudi"  {{ $role=='dudi'?'selected':'' }}>DUDI</option>
            <option value="admin" {{ $role=='admin'?'selected':'' }}>Admin</option>
        </select>
    </form>

    <a href="{{ route('admin.users.export', ['role'=>$role]) }}" 
       class="btn btn-secondary">
        Export ({{ strtoupper($role) }})
    </a>

    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importModal">
        Import Data
    </button>

    <a href="{{ route('admin.generate.login.cards',['role'=>$role]) }}" 
       class="btn btn-success">
        Kartu Login
    </a>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">Kembali</a>
</div>

{{-- BAR AKSI MASSAL --}}
<div class="mb-2">
    <button class="btn btn-danger btn-sm" onclick="hapusTerpilih()">
        🗑 Hapus Terpilih
    </button>
</div>

<div class="card">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover align-middle">
<thead class="table-light">
<tr>
    <th width="30">
        <input type="checkbox" id="checkAll">
    </th>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Info Tambahan</th>
    <th width="220">Aksi</th>
</tr>
</thead>

<tbody>
@forelse ($users as $u)
<tr>
    <td>
        <input type="checkbox" class="checkItem" value="{{ $u->id }}">
    </td>

    <td>{{ $u->id }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>

    <td>
        <span class="badge bg-secondary">{{ strtoupper($u->role) }}</span>
    </td>

    {{-- INFO TAMBAHAN --}}
    <td>
        @if($u->role === 'siswa')
            <strong>Jurusan:</strong> {{ $u->siswaProfile->jurusan ?? '-' }} <br>
            <strong>Kelas:</strong> {{ $u->siswaProfile->kelas ?? '-' }}
        @elseif($u->role === 'dudi')
            <strong>Bidang:</strong> {{ $u->dudiProfile->bidang_kerja ?? '-' }}
        @else
            -
        @endif
    </td>

    {{-- AKSI --}}
    <td class="text-center">
        <div class="dropdown d-inline">
            <button class="btn btn-sm btn-outline-primary dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown">
                Aksi
            </button>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item"
                       href="{{ route('admin.users.edit',$u->id) }}">
                        ✏️ Edit User
                    </a>
                </li>

                <li>
                    <a class="dropdown-item"
                       href="#"
                       data-bs-toggle="modal"
                       data-bs-target="#editProfile{{ $u->id }}">
                        👤 Edit Profil
                    </a>
                </li>

                <li>
                    <a class="dropdown-item"
                       href="#"
                       data-bs-toggle="modal"
                       data-bs-target="#resetPass{{ $u->id }}">
                        🔑 Reset Password
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('admin.users.delete',$u->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                        @csrf
                        <button class="dropdown-item text-danger">
                            🗑 Hapus
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </td>
</tr>

{{-- ================= MODAL EDIT PROFIL ================= --}}
<div class="modal fade" id="editProfile{{ $u->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.users.updateProfile', $u->id) }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Edit Profil - {{ $u->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- SISWA --}}
                    @if($u->role === 'siswa')
                        <div class="mb-2">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap"
                                   class="form-control"
                                   value="{{ $u->siswaProfile->nama_lengkap ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Jurusan</label>
                            <input type="text" name="jurusan"
                                   class="form-control"
                                   value="{{ $u->siswaProfile->jurusan ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Kelas</label>
                            <input type="text" name="kelas"
                                   class="form-control"
                                   value="{{ $u->siswaProfile->kelas ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control">{{ $u->siswaProfile->alamat ?? '' }}</textarea>
                        </div>
                    @endif

                    {{-- DUDI --}}
                    @if($u->role === 'dudi')
                        <div class="mb-2">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan"
                                   class="form-control"
                                   value="{{ $u->dudiProfile->nama_perusahaan ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Bidang Kerja</label>
                            <input type="text" name="bidang_kerja"
                                   class="form-control"
                                   value="{{ $u->dudiProfile->bidang_kerja ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control">{{ $u->dudiProfile->alamat ?? '' }}</textarea>
                        </div>

                        <div class="mb-2">
                            <label>Kontak</label>
                            <input type="text" name="kontak"
                                   class="form-control"
                                   value="{{ $u->dudiProfile->kontak ?? '' }}">
                        </div>
                    @endif

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </div>
        </form>
    </div>
</div>


{{-- MODAL RESET PASSWORD --}}
<div class="modal fade" id="resetPass{{ $u->id }}">
<div class="modal-dialog">
<form method="POST" action="{{ route('admin.users.update',$u->id) }}">
@csrf
<div class="modal-content">
<div class="modal-header">
    <h5>Reset Password - {{ $u->name }}</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <input type="password" class="form-control" name="password" required>
    <input type="hidden" name="name" value="{{ $u->name }}">
    <input type="hidden" name="email" value="{{ $u->email }}">
    <input type="hidden" name="role" value="{{ $u->role }}">
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary">Simpan</button>
</div>
</div>
</form>
</div>
</div>

@empty
<tr>
<td colspan="7" class="text-center">Tidak ada data user</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>

{{-- SCRIPT --}}
<script>
document.getElementById('checkAll').addEventListener('change', function () {
    document.querySelectorAll('.checkItem').forEach(cb => {
        cb.checked = this.checked;
    });
});

function hapusTerpilih() {
    let ids = [];
    document.querySelectorAll('.checkItem:checked').forEach(cb => ids.push(cb.value));

    if (ids.length === 0) {
        alert('Pilih minimal satu user');
        return;
    }

    if (!confirm('Hapus ' + ids.length + ' user terpilih?')) return;

    let form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('admin.users.bulkDelete') }}";

    let token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = "{{ csrf_token() }}";
    form.appendChild(token);

    ids.forEach(id => {
        let i = document.createElement('input');
        i.type = 'hidden';
        i.name = 'ids[]';
        i.value = id;
        form.appendChild(i);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>

{{-- ==========================
     MODAL IMPORT USER
=========================== --}}
    <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form method="POST"
              action="{{ route('admin.users.import') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-upload"></i> Import Data User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold">File CSV</label>
                        <input type="file"
                               name="file"
                               class="form-control"
                               accept=".csv"
                               required>
                    </div>

                    <div class="alert alert-info py-2">
                        <small>
                            <b>Format CSV:</b><br>
                            <code>nama,email,password,role,nis,jurusan,kelas,alamat</code><br>
                            <span class="text-muted">
                                • <b>NIS, Jurusan, Kelas</b> hanya wajib untuk <b>Siswa</b><br>
                                • Role: <b>siswa | dudi | admin</b>
                            </span>
                        </small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-cloud-upload"></i> Import
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>



@endsection
