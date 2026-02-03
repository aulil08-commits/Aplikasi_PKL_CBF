<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengajuanPkl;
use App\Models\LowonganPkl;
use App\Models\Feedback;

class PengajuanController extends Controller
{
    public function ajukan($lowonganId, Request $r)
    {
        $user = Auth::user();
        $low = LowonganPkl::findOrFail($lowonganId);

        // cek apakah sudah pernah mengajukan ke lowongan yang sama
        $exists = PengajuanPkl::where('siswa_id',$user->id)
            ->where('lowongan_id',$low->id)
            ->first();

        if ($exists) {
            return back()->with('error','Anda sudah mengajukan lowongan ini.');
        }

        PengajuanPkl::create([
            'siswa_id' => $user->id,
            'lowongan_id' => $low->id,
            'status' => 'pending',
            'tanggal_pengajuan' => now(),
            'catatan_siswa' => $r->input('catatan','')
        ]);

        return back()->with('success','Pengajuan dikirim. Tunggu konfirmasi DUDI.');
    }

    public function riwayat()
    {
        $user = Auth::id();

        $riwayat = PengajuanPkl::where('siswa_id',$user)
            ->with(['lowongan.dudi.dudiProfile'])
            ->orderBy('id','desc')
            ->get();

        return view('siswa.riwayat.index', compact('riwayat'));
    }

    public function feedback(Request $r)
    {
        $data = $r->validate([
            'pengajuan_id' => 'required|exists:pengajuan_pkl,id',
            'rating'       => 'required|integer|min:1|max:5',
            'komentar'     => 'nullable|string|max:500',
            'to_user_id'   => 'required|exists:users,id',
        ]);

        // pastikan siswa hanya memberi feedback untuk pengajuannya sendiri
        $pengajuan = PengajuanPkl::find($data['pengajuan_id']);
        if ($pengajuan->siswa_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan');
        }

        Feedback::create([
            'pengajuan_id' => $data['pengajuan_id'],
            'from_user_id' => Auth::id(),
            'to_user_id'   => $data['to_user_id'],
            'rating'       => $data['rating'],
            'komentar'     => $data['komentar'] ?? null,
        ]);

        return back()->with('success','Terima kasih! Feedback Anda sudah tersimpan.');
    }
}
