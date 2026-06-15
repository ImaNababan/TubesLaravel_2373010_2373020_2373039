<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UploadSuratRequest;

class TuPengajuanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasRole(['manajer_operasional', 'tata_usaha']), 403);

        $kodeProdi = Auth::user()->activeProdiCodesFor(['manajer_operasional', 'tata_usaha']);

        $pengajuan = Pengajuan::with(['mahasiswa', 'jenisSurat', 'programStudi'])
            ->forProdi($kodeProdi)
            ->whereIn('status_pengajuan', ['disetujui', 'selesai'])
            ->latest('tanggal_persetujuan')
            ->paginate(10);

        return view('tu.index', compact('pengajuan'));
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole(['manajer_operasional', 'tata_usaha']), 403);
        $this->authorizeProdi($pengajuan);
        abort_unless(in_array($pengajuan->status_pengajuan, ['disetujui', 'selesai'], true), 403);

        $pengajuan->load(['mahasiswa', 'jenisSurat', 'programStudi', 'ska', 'skl', 'spm.mataKuliah', 'spm.anggota.mahasiswa', 'reviewer', 'uploader']);

        return view('tu.show', compact('pengajuan'));
    }

    public function generate(Request $request, Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole(['manajer_operasional', 'tata_usaha']), 403);
        $this->authorizeProdi($pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'disetujui', 422, 'Surat hanya bisa dibuat untuk pengajuan yang sudah disetujui.');

        $pengajuan->load(['mahasiswa', 'jenisSurat', 'programStudi', 'ska', 'skl', 'spm.mataKuliah', 'spm.anggota.mahasiswa', 'reviewer']);

        $pdf = Pdf::loadView('pengajuan.print', compact('pengajuan'))
            ->setPaper('a4', 'portrait');

        $filename = 'surat-selesai/' . uniqid('surat_') . '.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        $catatan = $request->input('catatan_tu');

        $pengajuan->update([
            'status_pengajuan' => 'selesai',
            'file_surat' => $filename,
            'tanggal_upload' => now(),
            'catatan_tu' => $catatan,
            'diupload_oleh' => Auth::id(),
        ]);

        Notifikasi::create([
            'user_id' => $pengajuan->mahasiswa->id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Surat selesai',
            'pesan' => 'Surat ' . $pengajuan->jenisSurat->nama_surat . ' sudah dibuat dan bisa didownload.',
        ]);

        return redirect()->route('tu.pengajuan.show', $pengajuan)->with('success', 'Surat berhasil dibuat.');
    }
    public function upload(UploadSuratRequest $request, Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole(['manajer_operasional', 'tata_usaha']), 403);
        $this->authorizeProdi($pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'disetujui', 422, 'Surat hanya bisa diupload untuk pengajuan yang sudah disetujui.');

        $filename = 'surat-selesai/' . uniqid('surat_') . '.pdf';
        Storage::disk('public')->put($filename, file_get_contents($request->file('file_surat')->getRealPath()));

        $pengajuan->update([
            'status_pengajuan' => 'selesai',
            'file_surat' => $filename,
            'tanggal_upload' => now(),
            'catatan_tu' => $request->catatan_tu,
            'diupload_oleh' => Auth::id(),
        ]);

        Notifikasi::create([
            'user_id' => $pengajuan->mahasiswa->id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Surat selesai',
            'pesan' => 'Surat ' . $pengajuan->jenisSurat->nama_surat . ' sudah diupload dan bisa didownload.',
        ]);

        return redirect()->route('tu.pengajuan.show', $pengajuan)->with('success', 'Surat berhasil diupload.');
    }

    private function authorizeProdi(Pengajuan $pengajuan): void
    {
        $kodeProdi = Auth::user()->activeProdiCodesFor(['manajer_operasional', 'tata_usaha']);
        abort_unless(in_array($pengajuan->kode_prodi, $kodeProdi, true), 403);
    }
}