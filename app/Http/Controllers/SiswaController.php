<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SiswaProfile;
use App\Models\LowonganPkl;
use App\Models\User;

class SiswaController extends Controller
{
    /* ===============================
     * DASHBOARD SISWA
     * =============================== */
    public function dashboard()
    {
        return view('siswa.dashboard');
    }

    /* ===============================
     * PROFILE SISWA (AMAN – AUTO CREATE)
     * =============================== */
    public function showProfile()
    {
        $user = Auth::user();

        $profile = SiswaProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap' => $user->name,
                'jurusan' => '-', // WAJIB agar tidak error SQL
            ]
        );

        return view('siswa.profile.show', compact('profile'));
    }

    public function editProfile()
    {
        $user = Auth::user();

        $profile = SiswaProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap' => $user->name,
                'jurusan' => '-', // WAJIB
            ]
        );

        return view('siswa.profile.edit', compact('profile'));
    }

    public function updateProfile(Request $r)
    {
        $user = Auth::user();

        $data = $r->validate([
            'nama_lengkap' => 'required|string',
            'nis'          => 'nullable|string',
            'nisn'         => 'nullable|string',
            'jurusan'      => 'nullable|string',
            'kelas'        => 'nullable|string',
            'alamat'       => 'nullable|string',
            'no_telepon'   => 'nullable|string',
            'skills'       => 'nullable|array',
            'minat'        => 'nullable|array',
            'lokasi_lat'   => 'nullable|numeric',
            'lokasi_lng'   => 'nullable|numeric',
            'foto'         => 'nullable|image|max:2048',
        ]);

        $profile = SiswaProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        if ($user->name !== $data['nama_lengkap']) {
            $user->update(['name' => $data['nama_lengkap']]);
        }

        // Upload foto
        if ($r->hasFile('foto')) {
            if ($profile->foto && file_exists(public_path('uploads/foto_siswa/'.$profile->foto))) {
                unlink(public_path('uploads/foto_siswa/'.$profile->foto));
            }

            $fotoName = time().'_'.$r->foto->getClientOriginalName();
            $r->foto->move(public_path('uploads/foto_siswa'), $fotoName);
            $profile->update(['foto' => $fotoName]);
        }

        return redirect()->route('siswa.profile')
            ->with('success', 'Profil berhasil diperbarui');
    }

    /* ===============================
     * LIST LOWONGAN (CBF – FINAL)
     * =============================== */
    public function listLowongan(Request $r)
    {
        $user = Auth::user();
        $siswaProfile = SiswaProfile::where('user_id', $user->id)->first();

        $query = LowonganPkl::with('dudi.dudiProfile')
            ->whereHas('dudi.dudiProfile', function ($q) {
                $q->where('status_verifikasi', 'verified');
            })
            ->where('status', 'aktif');

        if ($r->jurusan) {
            $query->whereJsonContains('jurusan_dibutuhkan', $r->jurusan);
        }

        $lowongans = $query->get();

        /* ===== CONTENT BASED FILTERING (AMAN) ===== */
        if ($siswaProfile) {

            $skillSiswa = is_array($siswaProfile->skills)
                ? $siswaProfile->skills
                : json_decode($siswaProfile->skills ?? '[]', true);

            $minatSiswa = is_array($siswaProfile->minat)
                ? $siswaProfile->minat
                : json_decode($siswaProfile->minat ?? '[]', true);

            foreach ($lowongans as $low) {

                $score = 0;

                // Cocokkan jurusan
                $jurusanLow = is_array($low->jurusan_dibutuhkan)
                    ? $low->jurusan_dibutuhkan
                    : json_decode($low->jurusan_dibutuhkan ?? '[]', true);

                if ($siswaProfile->jurusan && in_array($siswaProfile->jurusan, $jurusanLow)) {
                    $score += 40;
                }

                // Cocokkan skill
                $skillLow = is_array($low->skill_dibutuhkan)
                    ? $low->skill_dibutuhkan
                    : json_decode($low->skill_dibutuhkan ?? '[]', true);

                $score += count(array_intersect($skillSiswa, $skillLow)) * 10;

                // Cocokkan minat
                if ($low->posisi) {
                    foreach ($minatSiswa as $m) {
                        if (stripos($low->posisi, $m) !== false) {
                            $score += 20;
                            break;
                        }
                    }
                }

                // Cocokkan tools DUDI
                $toolsDudi = $low->dudi->dudiProfile->tools ?? [];
                if (!is_array($toolsDudi)) {
                    $toolsDudi = json_decode($toolsDudi ?? '[]', true) ?: [];
                }

                $score += count(array_intersect($skillSiswa, $toolsDudi)) * 10;

                if ($score > 100) $score = 100;

                $low->score = $score;
            }

            $lowongans = $lowongans->sortByDesc('score')->values();
        }

        return view('siswa.lowongan.index', compact('lowongans','siswaProfile'));
    }

    /* ===============================
     * DETAIL LOWONGAN
     * =============================== */
    public function showLowongan($id)
    {
        $lowongan = LowonganPkl::with('dudi.dudiProfile')->findOrFail($id);
        return view('siswa.lowongan.show', compact('lowongan'));
    }
}
