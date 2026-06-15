<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MataKuliahController extends Controller
{
    public function index(Request $request): View
    {
        $query = MataKuliah::with('programStudi')->orderBy('kode_prodi')->orderBy('semester');

        if ($request->filled('kode_prodi')) {
            $query->where('kode_prodi', $request->kode_prodi);
        }

        $matkul = $query->paginate(15)->withQueryString();
        $prodiList = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.matkul.index', compact('matkul', 'prodiList'));
    }

    public function create(): View
    {
        $prodiList = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.matkul.create', compact('prodiList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_mk' => ['required', 'string', 'max:20', 'unique:mata_kuliah,kode_mk'],
            'nama_mk' => ['required', 'string', 'max:100'],
            'kode_prodi' => ['required', 'string', 'exists:program_studi,kode_prodi'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
        ]);

        MataKuliah::create($validated);

        return redirect()->route('admin.matkul.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $matkul): View
    {
        $prodiList = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.matkul.edit', compact('matkul', 'prodiList'));
    }

    public function update(Request $request, MataKuliah $matkul): RedirectResponse
    {
        $validated = $request->validate([
            'nama_mk' => ['required', 'string', 'max:100'],
            'kode_prodi' => ['required', 'string', 'exists:program_studi,kode_prodi'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
        ]);

        $matkul->update($validated);

        return redirect()->route('admin.matkul.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $matkul): RedirectResponse
    {
        if ($matkul->suratPengantarMatkul()->exists()) {
            return redirect()->route('admin.matkul.index')->with('error', 'Mata kuliah tidak dapat dihapus karena sudah digunakan pada pengajuan surat.');
        }

        $matkul->delete();

        return redirect()->route('admin.matkul.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
