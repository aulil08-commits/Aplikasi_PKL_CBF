<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DudiProfile;
use App\Models\PengajuanPkl;
use App\Models\User;
use App\Models\LowonganPkl;

class DudiLowonganController extends Controller
{
    public function index()
    {
        $data = LowonganPkl::where('dudi_id', Auth::id())->orderBy('id', 'desc')->get();
        return view('dudi.lowongan.index', compact('data'));
    }

    public function create()
    {
        $masterJurusan = ['RPL','TSM','TKR','TBKR'];
        $masterSkill   = ['PHP','Laravel','JavaScript','MySQL','Figma','Tune Up','Teknik Mesin','Body Repair'];
        return view('dudi.lowongan.create', compact('masterJurusan','masterSkill'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'posisi'             => 'required|string|max:255', // Sinkron dengan DB
            'deskripsi'          => 'nullable|string',
            'kuota'              => 'required|numeric|min:1',
            'tanggal_buka'       => 'nullable|date',
            'tanggal_tutup'      => 'nullable|date|after_or_equal:tanggal_buka',
            'jurusan_dibutuhkan' => 'nullable|array',
            'skill_dibutuhkan'   => 'nullable|array',
        ]);

        LowonganPkl::create([
            'dudi_id'            => Auth::id(),
            'posisi'             => $r->posisi, // Menggunakan 'posisi' sesuai DB
            'deskripsi'          => $r->deskripsi,
            'kuota'              => $r->kuota,
            'jurusan_dibutuhkan' => $r->jurusan_dibutuhkan ?? [],
            'skill_dibutuhkan'   => $r->skill_dibutuhkan ?? [],
            'tools_dibutuhkan'   => $r->tools_dibutuhkan ?? '',
            'status'             => 'aktif',
            'tanggal_buka'       => $r->tanggal_buka,
            'tanggal_tutup'      => $r->tanggal_tutup,
        ]);

        return redirect()->route('dudi.lowongan.index')->with('success', 'Lowongan berhasil dibuat.');
    }

    public function edit($id)
    {
        $lowongan = LowonganPkl::where('id', $id)->where('dudi_id', Auth::id())->firstOrFail();
        $masterJurusan = ['RPL','TSM','TKR','TBKR'];
        $masterSkill   = ['PHP','Laravel','JavaScript','MySQL','Figma','Tune Up','Teknik Mesin','Body Repair'];
        return view('dudi.lowongan.edit', compact('lowongan', 'masterJurusan', 'masterSkill'));
    }

    public function update(Request $r, $id)
    {
        $r->validate([
            'posisi' => 'required|string|max:255',
            'kuota'  => 'required|numeric',
        ]);

        $lowongan = LowonganPkl::where('id', $id)->where('dudi_id', Auth::id())->firstOrFail();
        $lowongan->update([
            'posisi'             => $r->posisi,
            'deskripsi'          => $r->deskripsi,
            'kuota'              => $r->kuota,
            'jurusan_dibutuhkan' => $r->jurusan_dibutuhkan ?? [],
            'skill_dibutuhkan'   => $r->skill_dibutuhkan ?? [],
            'tanggal_buka'       => $r->tanggal_buka,
            'tanggal_tutup'      => $r->tanggal_tutup,
        ]);

        return redirect()->route('dudi.lowongan.index')->with('success', 'Lowongan diperbarui.');
    }

    public function delete($id)
    {
        LowonganPkl::where('id', $id)->where('dudi_id', Auth::id())->delete();
        return back()->with('success', 'Lowongan dihapus.');
    }
}