<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProdiController extends Controller
{
    public function index(): View
    {
        $prodi = ProgramStudi::orderBy('kode_prodi')->paginate(10);

        return view('admin.prodi.index', compact('prodi'));
    }

    public function create(): View
    {
        return view('admin.prodi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_prodi' => ['required', 'string', 'max:10', 'unique:program_studi,kode_prodi'],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:5'],
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('admin.prodi.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $prodi): View
    {
        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(Request $request, ProgramStudi $prodi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:5'],
        ]);

        $prodi->update($validated);

        return redirect()->route('admin.prodi.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $prodi): RedirectResponse
    {
        if ($prodi->users()->exists() || $prodi->pengajuan()->exists()) {
            return redirect()->route('admin.prodi.index')->with('error', 'Program studi tidak dapat dihapus karena masih digunakan.');
        }

        $prodi->delete();

        return redirect()->route('admin.prodi.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
