<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Surat - {{ $pengajuan->jenisSurat->nama_surat }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            background: #fff;
        }

        .page {
            width: 170mm;
            min-height: 277mm;
            margin: 0 auto;
            padding: 15mm 0 20mm 0;
        }

        /* ── KOP SURAT ── */
        .kop {
            width: 100%;
            border-collapse: collapse;
        }

        .kop td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 70px;
        }

        .kop-logo img {
            height: 70px;
            width: auto;
        }

        .kop-nama {
            padding-left: 10px;
            width: 160px;
            line-height: 1.2;
            font-family: Arial, sans-serif;
            color: #17608f;
            width: 200px;
        }

        .kop-nama .univ {
            font-size: 13pt;
            font-weight: normal;
        }

        .kop-nama .maranatha {
            font-size: 13pt;
            font-weight: bold;
        }

        .kop-nama .fakultas {
            font-size: 8pt;
            font-weight: bold;
            margin-top: 3px;
        }

        .kop-nama .prodi {
            font-size: 7.5pt;
            font-weight: normal;
        }

        .kop-alamat {
            text-align: left;
            vertical-align: top;
            font-family: Arial, sans-serif;
            font-size: 7pt;
            color: #17608f;
            line-height: 1.6;
            width: auto;
            padding-left: 20px;
        }

        .kop-divider {
            border: none;
            border-top: 2.5px solid #000;
            margin: 7px 0 20px 0;
        }

        /* ── JUDUL ── */
        .judul {
            text-align: center;
            margin-bottom: 22px;
        }

        .judul h3 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-family: 'Times New Roman', Times, serif;
        }

        .judul .nomor {
            font-size: 12pt;
            font-weight: bold;
            font-family: 'Times New Roman', Times, serif;
        }

        /* ── KONTEN ── */
        .content {
            font-size: 12pt;
            line-height: 1.8;
        }

        .content p {
            margin-bottom: 10px;
            text-align: justify;
        }

        .info-table {
            border-collapse: collapse;
            margin: 0 0 14px 30px;
        }

        .info-table td {
            vertical-align: top;
            padding: 1px 0;
            font-size: 12pt;
        }

        .info-table td.label {
            width: 120px;
        }

        .info-table td.sep {
            width: 25px;
        }

        /* SPM header info (tanggal, no, perihal) */
        .spm-header-table {
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .spm-header-table td {
            vertical-align: top;
            padding: 1px 0;
            font-size: 12pt;
        }

        .spm-header-table td.label {
            width: 80px;
        }

        .spm-header-table td.sep {
            width: 20px;
        }

        /* ── TANDA TANGAN ── */
        .signature {
            margin-top: 30px;
            font-size: 12pt;
            line-height: 1.8;
        }

        .signature .name {
            margin-top: 75px;
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            body {
                margin: 0;
                background: #fff;
            }
        }
    </style>
</head>

<body>
    <div class="page">

        @php
            $bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
            $kodeSurat = $pengajuan->jenisSurat->kode_surat;
            $nomorSurat = sprintf(
                '%03d/KAPRODI/S1%s/%s/%s',
                $pengajuan->id,
                strtoupper($pengajuan->programStudi->kode_prodi),
                $bulanRomawi[(int) $pengajuan->tanggal_pengajuan->format('n') - 1],
                $pengajuan->tanggal_pengajuan->format('Y')
            );
            $tanggalSurat = $pengajuan->tanggal_pengajuan->locale('id')->isoFormat('D MMMM YYYY');
            $programStudi = $pengajuan->programStudi->nama_prodi ?? 'Sistem Informasi';
            $mahasiswa = $pengajuan->mahasiswa ?? auth()->user();
            $logoPath = public_path('assets/img/Logo.png');

            $judulSurat = match ($kodeSurat) {
                'SKA' => 'Surat Keterangan',
                'SKL' => 'Surat Keterangan Lulus',
                'SPM' => 'Surat Pengantar Tugas Mata Kuliah',
                default => $pengajuan->jenisSurat->nama_surat,
            };

            $kaprodi = \App\Models\JabatanProdi::with('user')
                ->where('kode_prodi', $pengajuan->kode_prodi)
                ->where('jabatan', 'kaprodi')
                ->whereNull('tanggal_selesai')
                ->first()?->user;
            $namaKaprodi = $kaprodi?->name ?? 'Ketua Program Studi';
            $nikKaprodi = $kaprodi?->nomor_induk ?? '-';
        @endphp

        <table class="kop">
            <tr>
                <td class="kop-logo">
                    <img src="{{ $logoPath }}" alt="Logo UKM">
                </td>
                <td class="kop-nama">
                    <div style="font-size:12pt; color:#17608f; font-family:Arial,sans-serif; line-height:1.2;">
                        UNIVERSITAS<br>KRISTEN<br><strong>MARANATHA</strong>
                    </div>
                    <div class="fakultas">Fakultas Teknologi dan Rekayasa Cerdas</div>
                    <div class="prodi">Program Sarjana {{ $programStudi }}</div>
                </td>
                <td class="kop-alamat">
                    Jl. Prof. drg. Surya Sumantri, M.P.H. No. 65<br>
                    Bandung - 40164, Jawa Barat, Indonesia<br>
                    Telp: +62 22-201 2186 / 200 3450, ext. 1740<br>
                    Fax: +62 22-201 7622<br>
                    Email: infosys.smartech@maranatha.edu<br>
                    www.maranatha.edu
                </td>
            </tr>
        </table>
        <br>

        @if($kodeSurat === 'SPM')

            <table class="spm-header-table">
                <tr>
                    <td colspan="3">Bandung, {{ $tanggalSurat }}</td>
                </tr>
                <tr>
                    <td class="label">No.</td>
                    <td class="sep">:</td>
                    <td>{{ $nomorSurat }}</td>
                </tr>
                <tr>
                    <td class="label">Perihal</td>
                    <td class="sep">:</td>
                    <td>Permohonan Ijin</td>
                </tr>
                <tr>
                    <td class="label">Lampiran</td>
                    <td class="sep">:</td>
                    <td>Surat Pernyataan.</td>
                </tr>
            </table>

            <div class="content">
                <p>Kepada Yth :</p>
                <p style="margin-bottom:4px;">{{ $pengajuan->spm->jabatan_pic ?? 'Kepala Divisi' }}
                    {{ $pengajuan->spm->divisi_perusahaan ?? '' }}
                </p>
                <p style="margin-bottom:4px;">{{ $pengajuan->spm->tujuan_perusahaan ?? '' }}</p>
                <p style="margin-bottom:18px;">Bandung</p>

                <p>Dengan hormat,</p>
                <p>Sehubungan dengan adanya mahasiswa kami yang sedang mengerjakan salah satu Tugas Kuliah
                    {{ $pengajuan->spm->mataKuliah->nama_mk ?? '' }}
                    ({{ $pengajuan->spm->kode_mk }}) di Program Studi S1-{{ $programStudi }}, maka
                    bersama surat ini kami mohon kesediaan Bapak/ Ibu untuk memberikan ijin kepada:
                </p>

                @foreach($pengajuan->spm->anggota as $index => $anggota)
                    @php $namaAnggota = $anggota->mahasiswa?->name ?? $anggota->nomor_induk; @endphp
                    <table class="info-table" style="margin-bottom:4px;">
                        <tr>
                            <td class="label">{{ $index + 1 }}. Nama</td>
                            <td class="sep">:</td>
                            <td>{{ $namaAnggota }}</td>
                        </tr>
                        <tr>
                            <td class="label">&nbsp;&nbsp;&nbsp;NRP</td>
                            <td class="sep">:</td>
                            <td>{{ $anggota->nomor_induk }}</td>
                        </tr>
                    </table>
                @endforeach

                <p style="margin-top:8px;">Untuk mengambil informasi berupa {{ $pengajuan->spm->keperluan }} yang diperlukan
                    sehubungan dengan Tugas Kuliah tersebut. Adapun batasan materi dan dokumen yang diberikan
                    kepada mahasiswa kami, dapat ditentukan oleh pihak perusahaan setempat.</p>

                <p>Demikian surat permohonan ijin ini kami sampaikan, terima kasih sebesar-besarnya atas
                    bantuan dan perhatiannya.</p>
            </div>

            <div class="signature">
                <p>Hormat kami,</p>
                <p class="name">{{ $namaKaprodi }}</p>
                <p>Ketua Program Studi Sarjana {{ $programStudi }}</p>
            </div>

            @if($kodeSurat === 'SPM')
                <div style="page-break-before: always; padding-top: 15mm;">

                    {{-- KOP SURAT sama --}}
                    <table class="kop">
                        <tr>
                            <td class="kop-logo"><img src="{{ $logoPath }}" alt="Logo UKM"></td>
                            <td class="kop-nama">
                                <div style="font-size:12pt; color:#003399; font-family:Arial,sans-serif; line-height:1.2;">
                                    UNIVERSITAS<br>KRISTEN<br><strong>MARANATHA</strong>
                                </div>
                                <div class="fakultas">Fakultas Teknologi dan Rekayasa Cerdas</div>
                                <div class="prodi">Program Sarjana {{ $programStudi }}</div>
                            </td>
                            <td class="kop-alamat">
                                Jl. Prof. drg. Surya Sumantri, M.P.H. No. 65<br>
                                Bandung - 40164, Jawa Barat, Indonesia<br>
                                Telp: +62 22-201 2186 / 200 3450, ext. 1740<br>
                                Fax: +62 22-201 7622<br>
                                Email: infosys.smartech@maranatha.edu<br>
                                www.maranatha.edu
                            </td>
                        </tr>
                    </table>
                    <hr class="kop-divider">

                    {{-- INFO KIRI --}}
                    <p style="font-size:12pt; margin-bottom:18px;">Bandung, {{ $tanggalSurat }}</p>

                    <p style="font-size:12pt; margin-bottom:4px;">Kepada Yth :</p>
                    <p style="font-size:12pt; margin-bottom:4px;">{{ $pengajuan->spm->jabatan_pic ?? 'Kepala Divisi' }}
                        {{ $pengajuan->spm->divisi_perusahaan ?? '' }}
                    </p>
                    <p style="font-size:12pt; margin-bottom:4px;">{{ $pengajuan->spm->tujuan_perusahaan ?? '' }}</p>
                    <p style="font-size:12pt; margin-bottom:24px;">Bandung</p>

                    {{-- JUDUL --}}
                    <div class="judul">
                        <h3>Surat Pernyataan</h3>
                    </div>

                    <div class="content">
                        <p>Yang bertanda tangan dibawah ini :</p>
                        <table class="info-table">
                            <tr>
                                <td class="label">Nama</td>
                                <td class="sep">:</td>
                                <td>{{ $namaKaprodi }}</td>
                            </tr>
                            <tr>
                                <td class="label">Nik</td>
                                <td class="sep">:</td>
                                <td>{{ $nikKaprodi }}</td>
                            </tr>
                            <tr>
                                <td class="label">J a b a t a n</td>
                                <td class="sep">:</td>
                                <td>Ketua Program Sarjana {{ $programStudi }}</td>
                            </tr>
                            <tr>
                                <td class="label"></td>
                                <td class="sep"></td>
                                <td>Fakultas Teknologi Informasi dan Rekayasa Cerdas</td>
                            </tr>
                            <tr>
                                <td class="label"></td>
                                <td class="sep"></td>
                                <td>Universitas Kristen Maranatha Bandung</td>
                            </tr>
                        </table>

                        <p>Dengan ini menerangkan bahwa yang namanya tertera dibawah ini :</p>

                        @foreach($pengajuan->spm->anggota as $index => $anggota)
                            @php $namaAnggota = $anggota->mahasiswa?->name ?? $anggota->nomor_induk; @endphp
                            <table class="info-table" style="margin-bottom:4px;">
                                <tr>
                                    <td class="label">{{ $index + 1 }}. Nama</td>
                                    <td class="sep">:</td>
                                    <td>{{ $namaAnggota }}</td>
                                </tr>
                                <tr>
                                    <td class="label">&nbsp;&nbsp;&nbsp;NRP</td>
                                    <td class="sep">:</td>
                                    <td>{{ $anggota->nomor_induk }}</td>
                                </tr>
                            </table>
                        @endforeach

                        <p style="margin-top:10px;">Menyatakan bahwa, data {{ $pengajuan->spm->keperluan }} yang diminta dari
                            perusahaan
                            tidak akan dipublikasikan dan hanya akan digunakan untuk kepentingan pembelajaran saja.</p>

                        <p>Demikian surat pernyataan dibuat. Terima kasih sebesar-besarnya atas bantuan dan perhatiannya.</p>
                    </div>

                    <div class="signature">
                        <p>Hormat kami,</p>
                        <p class="name">{{ $namaKaprodi }}</p>
                        <p>Ketua Program Studi Sarjana {{ $programStudi }}</p>
                    </div>

                </div>
            @endif

        @else

            <div class="judul">
                <h3>{{ strtoupper($judulSurat) }}</h3>
                <div class="nomor">No. {{ $nomorSurat }}</div>
            </div>

            <div class="content">
                <p>Yang bertanda tangan dibawah ini :</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Nama</td>
                        <td class="sep">:</td>
                        <td>{{ $namaKaprodi }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nik</td>
                        <td class="sep">:</td>
                        <td>{{ $nikKaprodi }}</td>
                    </tr>
                    <tr>
                        <td class="label">J a b a t a n</td>
                        <td class="sep">:</td>
                        <td>Ketua Program Sarjana {{ $programStudi }}</td>
                    </tr>
                    <tr>
                        <td class="label"></td>
                        <td class="sep"></td>
                        <td>Fakultas Teknologi dan Rekayasa Cerdas</td>
                    </tr>
                    <tr>
                        <td class="label"></td>
                        <td class="sep"></td>
                        <td>Universitas Kristen Maranatha Bandung</td>
                    </tr>
                </table>

                <p>Dengan ini menerangkan bahwa yang namanya tertera dibawah ini :</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Nama</td>
                        <td class="sep">:</td>
                        <td>{{ $mahasiswa->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">NRP</td>
                        <td class="sep">:</td>
                        <td>{{ $mahasiswa->nomor_induk }}</td>
                    </tr>
                    @if($kodeSurat === 'SKA')
                        <tr>
                            <td class="label">Program Studi</td>
                            <td class="sep">:</td>
                            <td>S1-{{ $programStudi }}</td>
                        </tr>
                    @endif
                </table>

                @if($kodeSurat === 'SKA')
                    <p>Adalah benar Mahasiswa Aktif di Program Studi S1-{{ $programStudi }} Fakultas Teknologi dan Rekayasa
                        Cerdas pada Semester {{ $pengajuan->ska->semester }}
                        {{ $pengajuan->ska->tahun_akademik_awal }}/{{ $pengajuan->ska->tahun_akademik_akhir }},
                        dan surat ini dibuat atas permohonan yang bersangkutan untuk {{ $pengajuan->ska->keperluan }}.
                    </p>

                @elseif($kodeSurat === 'SKL')
                    <p>Pada tanggal {{ $pengajuan->skl->tanggal_lulus?->locale('id')->isoFormat('D MMMM YYYY') }}
                        yang bersangkutan telah dinyatakan <u><strong>LULUS</strong></u> sebagai
                        {{ $pengajuan->skl->gelar }} pada Program Sarjana {{ $programStudi }}
                        Fakultas Teknologi dan Rekayasa Cerdas Universitas Kristen Maranatha.
                    </p>
                @endif

                <p>Demikian agar yang berkepentingan menjadi maklum dan surat ini dapat dipergunakan
                    sebagaimana mestinya.</p>
            </div>

            <div class="signature">
                <p>Bandung, {{ $tanggalSurat }}</p>
                <p>Hormat kami,</p>
                <p class="name">{{ $namaKaprodi }}</p>
                <p>Ketua Program Studi Sarjana {{ $programStudi }}</p>
            </div>

            @if($kodeSurat === 'SKL')
                <div style="page-break-before: always; padding-top: 15mm;">

                    <table class="kop">
                        <tr>
                            <td class="kop-logo"><img src="{{ $logoPath }}" alt="Logo UKM"></td>
                            <td class="kop-nama">
                                <div style="font-size:12pt; color:#17608f; font-family:Arial,sans-serif; line-height:1.2;">
                                    UNIVERSITAS<br>KRISTEN<br><strong>MARANATHA</strong>
                                </div>
                                <div class="fakultas">Fakultas Teknologi dan Rekayasa Cerdas</div>
                                <div class="prodi">Program Sarjana {{ $programStudi }}</div>
                            </td>
                            <td class="kop-alamat">
                                Jl. Prof. drg. Surya Sumantri, M.P.H. No. 65<br>
                                Bandung - 40164, Jawa Barat, Indonesia<br>
                                Telp: +62 22-201 2186 / 200 3450, ext. 1740<br>
                                Fax: +62 22-201 7622<br>
                                Email: infosys.smartech@maranatha.edu<br>
                                www.maranatha.edu
                            </td>
                        </tr>
                    </table>
                    <br>

                    <div style="text-align:center; margin:16px 0 20px 0;">
                        <strong style="font-size:13pt; letter-spacing:2px;">LAPORAN HASIL STUDI MAHASISWA</strong>
                    </div>

                    <div style="font-size:10pt; margin-bottom:16px;">

                        <table style="border-collapse:collapse; font-size:10pt;">
                            <tr>
                                <td style="width:170px;">Nama</td>
                                <td style="width:15px;">:</td>
                                <td>{{ strtoupper($mahasiswa->name) }}</td>&nbsp;&nbsp;&nbsp;
                                <td style="width:60px; text-align:right; vertical-align:top;" rowspan="6">[Foto]</td>
                            </tr>
                            <tr>
                                <td>Tempat/Tanggal Lahir</td>
                                <td>: </td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>NRP</td>
                                <td>: </td>
                                <td>{{ $mahasiswa->nomor_induk }}</td>
                            </tr>
                            <tr>
                                <td>Program Pendidikan Tinggi</td>
                                <td>: </td>
                                <td>Sarjana</td>
                            </tr>
                            <tr>
                                <td>Program Studi</td>
                                <td>: </td>
                                <td>{{ $programStudi }}</td>
                            </tr>
                            <tr>
                                <td>Kode Universitas</td>
                                <td>: </td>
                                <td>041007</td>
                            </tr>
                        </table>
                    </div>

                    @php
                        $nilaiList = \App\Models\NilaiMahasiswa::where('nomor_induk', $mahasiswa->nomor_induk)->orderBy('semester')->orderBy('kode_mk')->get();
                        $totalSks = $nilaiList->sum('sks');
                        $totalMutu = $nilaiList->sum('mutu');
                        $ipk = $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0;
                        $bySemester = $nilaiList->groupBy('semester');
                    @endphp

                    <table style="width:100%; border-collapse:collapse; font-size:8pt;">
                        <thead>
                            <tr style="border-bottom:1px solid #000;">
                                <th style="text-align:left; padding:2px 4px;">KODE</th>
                                <th style="text-align:left; padding:2px 4px;">MATA KULIAH</th>
                                <th style="padding:2px 4px;">H</th>
                                <th style="padding:2px 4px;">A</th>
                                <th style="padding:2px 4px;">K</th>
                                <th style="padding:2px 4px;">M</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bySemester as $semester => $mks)
                                <tr>
                                    <td colspan="6" style="font-weight:bold; padding:4px 4px 2px 4px;">Semester {{ $semester }}</td>
                                </tr>
                                @foreach($mks as $mk)
                                    <tr>
                                        <td style="padding:1px 4px;">{{ $mk->kode_mk }}</td>
                                        <td style="padding:1px 4px;">{{ $mk->nama_mk }}</td>
                                        <td style="padding:1px 4px; text-align:center;">{{ $mk->huruf_mutu }}</td>
                                        <td style="padding:1px 4px; text-align:center;">{{ number_format($mk->angka_mutu, 2) }}</td>
                                        <td style="padding:1px 4px; text-align:center;">{{ $mk->sks }}</td>
                                        <td style="padding:1px 4px; text-align:center;">{{ number_format($mk->mutu, 2) }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>

                    <div style="font-size:9pt; margin-top:10px; border-top:1px solid #000; padding-top:6px;">
                        <p>JUMLAH &nbsp;:&nbsp; K = {{ $totalSks }} &nbsp;&nbsp;&nbsp; M = {{ number_format($totalMutu, 1) }}
                        </p>
                        <br>
                        <p>Kredit yang Sudah Ditempuh = {{ $totalSks }}</p>
                        <p>Indeks Prestasi Kumulatif = {{ number_format($ipk, 2) }}</p>
                        <br>
                        <p style="font-size:8pt;">A = 4.00 ; B+ = 3.50 ; B = 3.00 ; C+ = 2.50 ; C = 2.00 ; D = 1.00 ; E = 0.00 ;
                            T = 0.00 ; F = 0.00</p>
                        <p style="font-size:8pt;">H = HURUF MUTU ; A = ANGKA MUTU ; K = KREDIT SKS ; M = MUTU (PERKALIAN A & K)
                            ; L = LULUS ; T = TIDAK LULUS</p>
                    </div>

                    <div class="signature" style="margin-top:20px;">
                        <p>Bandung, {{ $tanggalSurat }}</p>
                        <p>Kaprodi Fakultas Teknologi dan Rekayasa Cerdas,</p>
                        <p class="name">{{ $namaKaprodi }}</p>
                    </div>

                </div>
            @endif
        @endif

    </div>
</body>

</html>