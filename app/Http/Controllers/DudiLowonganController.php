<?php

namespace App\Http\Controllers;

use App\Models\LowonganPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DudiLowonganController extends Controller
{
    // ============================
    // LIST LOWONGAN DUDI
    // ============================
    public function index()
    {
        $dudiId = Auth::id();

        // Ambil semua lowongan milik DUDI
        $data = LowonganPkl::where('dudi_id', $dudiId)
            ->orderBy('id', 'desc')
            ->get();

        return view('dudi.lowongan.index', compact('data'));
    }

    // ============================
    // TAMPILKAN FORM CREATE
    // ============================
    public function create()
    {
        $masterJurusan = ['RPL','TSM','TKR','TBKR'];
        $masterSkill   = [
            'PHP','Laravel','JavaScript','MySQL','Figma',
            'Tune Up','Teknik Mesin','Body Repair'
        ];

        return view('dudi.lowongan.create', compact('masterJurusan','masterSkill'));
    }

    // ============================
    // SIMPAN DATA LOWONGAN
    // ============================
    public function store(Request $r)
    {
        $r->validate([
            'judul' => 'required|string|max:191',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|numeric',
            'jurusan_dibutuhkan' => 'nullable|array',
            'skill_dibutuhkan' => 'nullable|array',
            'tools_dibutuhkan' => 'nullable|string', // teks bebas
        ]);

        LowonganPkl::create([
            'dudi_id' => Auth::id(),
            'judul' => $r->judul,
            'deskripsi' => $r->deskripsi,
            'kuota' => $r->kuota,

            // selalu array supaya aman
            'jurusan_dibutuhkan' => $r->jurusan_dibutuhkan ?? [],
            'skill_dibutuhkan'   => $r->skill_dibutuhkan ?? [],

            // tools bebas (TEXT)
            'tools_dibutuhkan'   => $r->tools_dibutuhkan ?? '',

            'status' => 'aktif',
        ]);

        return redirect()->route('dudi.lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    // ============================
    // EDIT LOWONGAN
    // ============================
    public function edit($id)
    {
        $dudiId = Auth::id();

        $lowongan = LowonganPkl::where('id', $id)
            ->where('dudi_id', $dudiId)
            ->firstOrFail();

        $masterJurusan = ['RPL','TSM','TKR','TBKR'];
        $masterSkill   = [
            'PHP','Laravel','JavaScript','MySQL','Figma',
            'Tune Up','Teknik Mesin','Body Repair'
        ];

        return view('dudi.lowongan.edit', compact('lowongan','masterJurusan','masterSkill'));
    }

    // ============================
    // UPDATE LOWONGAN
    // ============================
    public function update(Request $r, $id)
    {
        $r->validate([
            'judul' => 'required|string|max:191',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|numeric',
            'jurusan_dibutuhkan' => 'nullable|array',
            'skill_dibutuhkan' => 'nullable|array',
            'tools_dibutuhkan' => 'nullable|string',
        ]);

        $lowongan = LowonganPkl::where('id', $id)
            ->where('dudi_id', Auth::id())
            ->firstOrFail();

        $lowongan->update([
            'judul' => $r->judul,
            'deskripsi' => $r->deskripsi,
            'kuota' => $r->kuota,
            'jurusan_dibutuhkan' => $r->jurusan_dibutuhkan ?? [],
            'skill_dibutuhkan' => $r->skill_dibutuhkan ?? [],
            'tools_dibutuhkan' => $r->tools_dibutuhkan ?? '',
        ]);

        return redirect()->route('dudi.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    // ============================
    // HAPUS LOWONGAN
    // ============================
    public function delete($id)
    {
        $lowongan = LowonganPkl::where('id', $id)
            ->where('dudi_id', Auth::id())
            ->firstOrFail();

        $lowongan->delete();

        return back()->with('success', 'Lowongan berhasil dihapus.');
    }
}
