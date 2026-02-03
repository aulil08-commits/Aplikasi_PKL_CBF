<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DudiProfile;
use App\Models\SiswaProfile;
use App\Models\LowonganPkl;
use App\Models\PengajuanPkl;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    /* ======================
     *   DASHBOARD
     * ====================== */
    public function dashboard()
    {
        return view('admin.dashboard', [
            'jumlahSiswa'        => User::where('role', 'siswa')->count(),
            'jumlahDudi'         => User::where('role', 'dudi')->count(),
            'totalLowongan'      => LowonganPkl::count(),
            'totalPengajuan'     => PengajuanPkl::count(),
            'pengajuanDiterima'  => PengajuanPkl::where('status', 'diterima')->count(),
            'pengajuanDitolak'   => PengajuanPkl::where('status', 'ditolak')->count(),
            'pengajuanPending'   => PengajuanPkl::where('status', 'pending')->count(),
            'dudiBelumVerifikasi'=> DudiProfile::where('status_verifikasi', 'pending')
                                        ->orWhereNull('status_verifikasi')
                                        ->count()
        ]);
    }

    /* ======================
     *   MANAJEMEN USER
     * ====================== */
    public function users(Request $r)
    {
        $role = $r->query('role', 'all');
        $query = User::query();

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        $users = $query->with(['siswaProfile', 'dudiProfile'])->get();

        return view('admin.users', [
            'users' => $users,
            'role'  => $role,
            'totalSiswa' => User::where('role', 'siswa')->count(),
            'totalDudi'  => User::where('role', 'dudi')->count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
        ]);
    }

    public function createUser()
    {
        return view('admin.user-create');
    }

    public function storeUser(Request $r)
    {
        $r->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:siswa,dudi,admin',
        ]);

        $user = User::create([
            'name'     => $r->name,
            'email'    => $r->email,
            'plain_password' => $r->password,
            'password' => bcrypt($r->password),
            'role'     => $r->role
        ]);

        if ($r->role === 'siswa') {
            SiswaProfile::create([
                'user_id'      => $user->id,
                'nama_lengkap' => $r->name,
                'jurusan'      => $r->jurusan ?? null,
                'kelas'        => $r->kelas ?? null,
                'alamat'       => $r->alamat ?? null,
            ]);
        }

        if ($r->role === 'dudi') {
            DudiProfile::create([
                'user_id'           => $user->id,
                'nama_perusahaan'   => $r->name,
                'bidang_kerja'      => '-',
                'alamat'            => '-',
                'kontak'            => '-',
                'deskripsi'         => null,
                'kriteria_jurusan'  => json_encode([]),
                'kriteria_skill'    => json_encode([]),
                'tools'             => json_encode([]),
                'google_maps'       => null,
                'lokasi_lat'        => null,
                'lokasi_lng'        => null,
                'status_verifikasi' => 'pending'
            ]);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function generateLoginCards(Request $request)
    {
        $role = $request->query('role');

        $users = User::when($role !== 'all', function ($q) use ($role) {
            return $q->where('role', $role);
        })->get();

        $cards = $users->map(function ($user) {
            return [
                'name'     => $user->name,
                'email'    => $user->email,
                'role'     => $user->role,
                'password' => $user->plain_password ?? '********',
                'nis'      => optional($user->siswaProfile)->nis,
            ];
        });

        return view('admin.login-cards', compact('cards'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user-edit', compact('user'));
    }

    public function updateUser(Request $r, $id)
    {
        $user = User::findOrFail($id);

        $r->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:siswa,dudi,admin',
        ]);

        $oldRole = $user->role;
        $newRole = $r->role;

        $user->name  = $r->name;
        $user->email = $r->email;

        if ($oldRole !== $newRole) {
            optional($user->siswaProfile)->delete();
            optional($user->dudiProfile)->delete();

            if ($newRole === 'siswa') {
                SiswaProfile::create([
                    'user_id'      => $user->id,
                    'nama_lengkap' => $user->name
                ]);
            }

            if ($newRole === 'dudi') {
                DudiProfile::create([
                    'user_id'           => $user->id,
                    'nama_perusahaan'   => $user->name,
                    'status_verifikasi' => 'pending'
                ]);
            }
        }

        if ($r->filled('password')) {
            $r->validate(['password' => 'min:6']);
            $user->password = bcrypt($r->password);
        }

        $user->role = $newRole;
        $user->save();

        return redirect()->route('admin.users')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function updateRole(Request $r, $id)
    {
        $user = User::findOrFail($id);

        if (!in_array($r->role, ['siswa', 'dudi', 'admin'])) {
            return back()->with('error', 'Role tidak valid');
        }

        $user->role = $r->role;
        $user->save();

        return back()->with('success', 'Role berhasil diperbarui.');
    }

    /* ======================
     * EDIT PROFIL (ADMIN)
     * ====================== */
    public function updateProfile(Request $r, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'siswa') {
            optional($user->siswaProfile)->update([
                'nama_lengkap' => $r->nama_lengkap,
                'jurusan'      => $r->jurusan,
                'kelas'        => $r->kelas,
                'alamat'       => $r->alamat,
            ]);
        }

        if ($user->role === 'dudi') {
            optional($user->dudiProfile)->update([
                'nama_perusahaan' => $r->nama_perusahaan,
                'bidang_kerja'    => $r->bidang_kerja,
                'alamat'          => $r->alamat,
                'kontak'          => $r->kontak,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        optional($user->siswaProfile)->delete();
        optional($user->dudiProfile)->delete();

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    /* ======================
     * BULK DELETE
     * ====================== */
    public function bulkDelete(Request $r)
    {
        $users = User::whereIn('id', $r->ids)->get();

        foreach ($users as $u) {
            optional($u->siswaProfile)->delete();
            optional($u->dudiProfile)->delete();
            $u->delete();
        }

        return back()->with('success','User terpilih berhasil dihapus');
    }

    /* ======================
     * EXPORT USER
     * ====================== */
    public function exportUsers(Request $r)
    {
        $role = $r->role ?? 'all';

        $query = User::query();
        if ($role !== 'all') $query->where('role', $role);

        $users = $query->get();

        $filename = "data_user_{$role}_" . date('Ymd_His') . ".csv";
        $handle = fopen($filename, 'w+');

        fputcsv($handle, ['Nama','Email','Role','NIS','Alamat']);

        foreach ($users as $u) {
            fputcsv($handle, [
                $u->name,
                $u->email,
                $u->role,
                $u->role === 'siswa' ? ($u->siswaProfile->nis ?? '') : '',
                $u->role === 'siswa'
                    ? ($u->siswaProfile->alamat ?? '')
                    : ($u->dudiProfile->alamat ?? ''),
            ]);
        }

        fclose($handle);
        return Response::download($filename)->deleteFileAfterSend(true);
    }

    /* ======================
     * IMPORT USER
     * ====================== */
 
    public function importUsers(Request $r)
    {
        $r->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = fopen($r->file('file'), 'r');
        $skip = true;

        while (($row = fgetcsv($file)) !== false) {

            if ($skip) {
                $skip = false;
                continue;
            }

            [$nama,$email,$password,$role,$nis,$jurusan,$kelas,$alamat]
                = array_pad($row, 8, null);

            if (!$email || !$role) continue;

            // ✅ PINDAHKAN KE SINI (INI FIX UTAMA)
            $plainPassword = $password ?: '123456';
            $role = strtolower(trim($role));

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'            => $nama,
                    'plain_password'  => $plainPassword,
                    'password'        => bcrypt($plainPassword),
                    'role'            => $role,
                ]
            );

            // ===== SISWA =====
            if ($role === 'siswa') {
                SiswaProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama_lengkap' => $nama,
                        'nis'          => $nis,
                        'jurusan'      => $jurusan,
                        'kelas'        => $kelas,
                        'alamat'       => $alamat,
                    ]
                );
            }

            // ===== DUDI =====
            if ($role === 'dudi') {
                DudiProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama_perusahaan'   => $nama,
                        'alamat'            => $alamat,
                        'bidang_kerja'      => '-',
                        'kontak'            => '-',
                        'deskripsi'         => null,
                        'kriteria_jurusan'  => json_encode([]),
                        'kriteria_skill'    => json_encode([]),
                        'tools'             => json_encode([]),
                        'status_verifikasi' => 'pending',
                    ]
                );
            }
        }

        fclose($file);

        return back()->with('success', 'Import user berhasil.');
}

    /* ======================
     * VERIFIKASI DUDI
     * ====================== */
    public function verifikasiDudi()
    {
        $dudi = DudiProfile::where('status_verifikasi','pending')
            ->orWhereNull('status_verifikasi')
            ->get();

        return view('admin.verifikasi-dudi', compact('dudi'));
    }

    public function approveDudi($id)
    {
        $profile = DudiProfile::where('user_id',$id)->firstOrFail();
        $profile->update([
        'status_verifikasi'=>'verified',
        'verified_at'=>now()
        ]);

        return back()->with('success','DUDI berhasil diverifikasi.');
    }

    public function bulkApproveDudi(Request $request)
    {
        if (!$request->dudi_ids) {
            return back()->with('error', 'Tidak ada DUDI yang dipilih');
        }

        DudiProfile::whereIn('user_id', $request->dudi_ids)
            ->update([
                'status_verifikasi' => 'verified',
                'verified_at' => now(),
            ]);
            return redirect('/admin/verifikasi-dudi')
        ->with('success', 'DUDI terpilih berhasil diverifikasi');

    }


    public function rejectDudi(Request $r, $id)
    {
        $r->validate(['alasan_penolakan'=>'required|string']);

        $profile = DudiProfile::where('user_id',$id)->firstOrFail();
        $profile->update([
            'status_verifikasi'=>'rejected',
            'verified_at'=>null,
            'admin_id'=>Auth::id()
        ]);

        return back()->with('success','DUDI ditolak.');
    }

    /* ======================
     * JURUSAN
     * ====================== */
    public function jurusan()
    {
        $jurusan = Jurusan::orderBy('nama')->get();
        return view('admin.jurusan', compact('jurusan'));
    }

    public function storeJurusan(Request $r)
    {
        $r->validate(['nama'=>'required|string|max:100']);

        Jurusan::create([
            'kode'=>substr(strtoupper($r->nama),0,3),
            'nama'=>$r->nama
        ]);

        return back()->with('success','Jurusan berhasil ditambahkan.');
    }

    public function updateJurusan(Request $r, $id)
    {
        $r->validate(['nama'=>'required|string|max:100']);
        Jurusan::where('id',$id)->update(['nama'=>$r->nama]);
        return back()->with('success','Jurusan diperbarui.');
    }

    public function deleteJurusan($id)
    {
        Jurusan::where('id',$id)->delete();
        return back()->with('success','Jurusan dihapus.');
    }
}
