@extends('layouts.app')

@section('title','Pengajuan PKL')

@section('content')
<div class="container">
    <h3 class="mb-4">Pengajuan PKL Masuk</h3>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Lowongan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $p->siswa->name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ $p->siswa->email ?? '' }}</small>
                                @if($p->siswa->siswaProfile)
                                    <div><small class="text-muted">{{ $p->siswa->siswaProfile->jurusan ?? '' }} • {{ $p->siswa->siswaProfile->kelas ?? '' }}</small></div>
                                @endif
                            </td>
                            <td>{{ $p->lowongan->posisi ?? 'Lowongan dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan ?? $p->created_at)->format('d M Y H:i') }}</td>
                            <td>
                                @if($p->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($p->status == 'diterima') <span class="badge bg-success">Diterima</span>
                                @else <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status == 'pending')
                                    <form action="{{ route('dudi.terima', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm" onclick="return confirm('Terima pengajuan?')">Terima</button>
                                    </form>

                                    <button class="btn btn-danger btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $p->id }}">Tolak</button>

                                    <!-- Modal Tolak -->
                                    <div class="modal fade" id="tolakModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('dudi.tolak', $p->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Tolak Pengajuan - {{ $p->siswa->name ?? 'Siswa' }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>Alasan Penolakan (wajib)</label>
                                                            <textarea name="catatan_tolak" class="form-control" rows="4" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button class="btn btn-danger">Tolak & Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <small class="text-muted">Tidak ada aksi</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
