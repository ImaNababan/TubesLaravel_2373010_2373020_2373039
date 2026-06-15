<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengajuanRequest;
use App\Models\AnggotaSpm;
use App\Models\JabatanProdi;
use App\Models\JenisSurat;
use App\Models\MataKuliah;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\SuratKeteranganAktif;
use App\Models\SuratKeteranganLulus;
use App\Models\SuratPengantarMatkul;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasRole('mahasiswa'), 403);

        $pengajuan = Pengajuan::with(['jenisSurat', 'programStudi'])
            ->where('nomor_induk', Auth::user()->nomor_induk)
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('pengajuan.index', compact('pengajuan'));
    }

    public function create()
    {
        abort_unless(Auth::user()->hasRole('mahasiswa'), 403);

        $jenisSurat = JenisSurat::orderBy('kode_surat')->get();
        $mataKuliah = MataKuliah::where('kode_prodi', Auth::user()->kode_prodi)
            ->orderBy('semester')
            ->orderBy('nama_mk')
            ->get();

        return view('pengajuan.create', compact('jenisSurat', 'mataKuliah'));
    }

    public function store(StorePengajuanRequest $request)
    {
        $user = Auth::user();
        $jenis = JenisSurat::findOrFail($request->jenis_surat_id);

        $pengajuan = DB::transaction(function () use ($request, $user, $jenis) {
            $pengajuan = Pengajuan::create([
                'nomor_induk' => $user->nomor_induk,
                'jenis_surat_id' => $jenis->id,
                'kode_prodi' => $user->kode_prodi,
                'status_pengajuan' => 'menunggu',
                'tanggal_pengajuan' => now(),
            ]);

            match ($jenis->kode_surat) {
                'SKA' => SuratKeteranganAktif::create([
                    'pengajuan_id' => $pengajuan->id,
                    'keperluan' => $request->keperluan,
                    'semester' => $request->semester,
                    'tahun_akademik_awal' => $request->tahun_akademik_awal,
                    'tahun_akademik_akhir' => $request->tahun_akademik_akhir,
                ]),
                'SKL' => SuratKeteranganLulus::create([
                    'pengajuan_id' => $pengajuan->id,
                    'tanggal_lulus' => $request->tanggal_lulus,
                    'gelar' => $request->gelar,
                ]),
                'SPM' => $this->storeSpm($request, $pengajuan),
                default => null,
            };

            $kaprodiIds = JabatanProdi::where('kode_prodi', $user->kode_prodi)
                ->where('jabatan', 'kaprodi')
                ->where('status', 'aktif')
                ->whereNull('tanggal_selesai')
                ->pluck('user_id');

            foreach ($kaprodiIds as $kaprodiId) {
                Notifikasi::create([
                    'user_id' => $kaprodiId,
                    'pengajuan_id' => $pengajuan->id,
                    'judul' => 'Pengajuan baru menunggu persetujuan',
                    'pesan' => $user->name.' mengajukan '.$jenis->nama_surat.'.',
                ]);
            }

            return $pengajuan;
        });

        return redirect()->route('pengajuan.show', $pengajuan)->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole('mahasiswa'), 403);
        abort_unless($pengajuan->nomor_induk === Auth::user()->nomor_induk, 403);

        $pengajuan->load(['jenisSurat', 'programStudi', 'ska', 'skl', 'spm.mataKuliah', 'spm.anggota.mahasiswa', 'reviewer', 'uploader']);

        return view('pengajuan.show', compact('pengajuan'));
    }

    public function download(Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole('mahasiswa'), 403);
        abort_unless($pengajuan->nomor_induk === Auth::user()->nomor_induk && $pengajuan->status_pengajuan === 'selesai', 403);
        abort_unless($pengajuan->file_surat && Storage::disk('public')->exists($pengajuan->file_surat), 404);

        return Storage::disk('public')->download($pengajuan->file_surat);
    }

    public function print(Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole('mahasiswa'), 403);
        abort_unless($pengajuan->nomor_induk === Auth::user()->nomor_induk, 403);
        abort_unless($pengajuan->status_pengajuan === 'selesai', 403);
        abort_unless($pengajuan->file_surat && Storage::disk('public')->exists($pengajuan->file_surat), 404);

        return Storage::disk('public')->response($pengajuan->file_surat);
    }

    private function storeSpm(StorePengajuanRequest $request, Pengajuan $pengajuan): SuratPengantarMatkul
    {
        $spm = SuratPengantarMatkul::create([
            'pengajuan_id' => $pengajuan->id,
            'kode_mk' => $request->kode_mk,
            'tujuan_perusahaan' => $request->tujuan_perusahaan,
            'alamat_perusahaan' => $request->alamat_perusahaan,
            'nama_pic_perusahaan' => $request->nama_pic_perusahaan,
            'jabatan_pic' => $request->jabatan_pic,
            'divisi_perusahaan' => $request->divisi_perusahaan,
            'keperluan' => $request->keperluan,
        ]);

        $anggota = collect($request->input('anggota_nomor_induk', []))
            ->push(Auth::user()->nomor_induk)
            ->filter()
            ->unique();

        foreach ($anggota as $nomorInduk) {
            AnggotaSpm::create([
                'spm_id' => $spm->id,
                'nomor_induk' => $nomorInduk,
            ]);
        }

        return $spm;
    }
}
