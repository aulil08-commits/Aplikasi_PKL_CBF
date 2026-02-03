@extends('layouts.app')

@section('title','Data Feedback')

@section('content')
<h3>Data Feedback untuk Evaluasi Sekolah</h3>
<hr>

@if($feedback->count() > 0)
    @foreach($feedback as $f)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5>
                        Dari: {{ $f->fromUser->name ?? 'N/A' }} 
                        → 
                        Kepada: {{ $f->toUser->name ?? 'N/A' }}
                    </h5>
                    <p class="text-muted mb-1">
                        <strong>Rating:</strong> 
                        @for($i = 1; $i <= 5; $i++)
                            <span class="text-warning">{{ $i <= $f->rating ? '★' : '☆' }}</span>
                        @endfor
                        ({{ $f->rating }}/5)
                    </p>
                    @if($f->pengajuan)
                    <p class="text-muted mb-0">
                        <strong>Pengajuan ID:</strong> {{ $f->pengajuan_id }}
                    </p>
                    @endif
                </div>
                <span class="badge bg-info">FEEDBACK</span>
            </div>

            @if($f->komentar)
            <div class="mb-2">
                <strong>Komentar:</strong>
                <p class="mb-0">{{ $f->komentar }}</p>
            </div>
            @endif
        </div>
    </div>
    @endforeach
@else
    <div class="alert alert-info">
        Belum ada data feedback.
    </div>
@endif

<div class="mt-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
</div>

@endsection

