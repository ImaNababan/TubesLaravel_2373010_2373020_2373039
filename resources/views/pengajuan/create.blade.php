@extends('layout.master')

@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Ajukan Surat</h4>
                </div>
                @include('partials.alerts')
                <form method="POST" action="{{ route('pengajuan.store') }}">
                    @csrf
                    <div class="card shadow border-top border-primary">
                        <div class="card-header bg-primary text-white">
                            <div class="card-title">Form Pengajuan Surat</div>
                            <div class="card-category text-white">Lengkapi data sesuai jenis surat yang dipilih. Sistem
                                akan menampilkan field khusus secara otomatis.</div>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-4">
                                <label for="jenis_surat_id" class="font-weight-bold">Jenis Surat</label>
                                <select name="jenis_surat_id" id="jenis_surat_id" class="form-control" required>
                                    <option value="">Pilih jenis surat</option>
                                    @foreach($jenisSurat as $jenis)
                                        <option value="{{ $jenis->id }}" data-kode="{{ $jenis->kode_surat }}"
                                            @selected(old('jenis_surat_id') == $jenis->id)>{{ $jenis->kode_surat }} -
                                            {{ $jenis->nama_surat }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Setiap jenis surat menampilkan field khusus yang harus
                                    diisi.</small>
                            </div>

                            <div class="surat-section" data-section="SKA">
                                <div class="card mb-3 border border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Surat Keterangan Mahasiswa Aktif</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row gx-3 gy-3">
                                            <div class="col-md-6 form-group">
                                                <label>Keperluan</label>
                                                <input name="keperluan" class="form-control" value="{{ old('keperluan') }}"
                                                    placeholder="Contoh: Beasiswa" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Semester</label>
                                                <input name="semester" class="form-control" value="{{ old('semester') }}"
                                                    placeholder="Contoh: Genap" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Tahun Akademik Awal</label>
                                                <input name="tahun_akademik_awal" type="number" class="form-control"
                                                    value="{{ old('tahun_akademik_awal') }}" placeholder="2025" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Tahun Akademik Akhir</label>
                                                <input name="tahun_akademik_akhir" type="number" class="form-control"
                                                    value="{{ old('tahun_akademik_akhir') }}" placeholder="2026" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="surat-section" data-section="SKL">
                                <div class="card mb-3 border border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Surat Keterangan Lulus</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row gx-3 gy-3">
                                            <div class="col-md-6 form-group">
                                                <label>Tanggal Lulus</label>
                                                <input name="tanggal_lulus" type="date" class="form-control"
                                                    value="{{ old('tanggal_lulus') }}" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Gelar</label>
                                                <input name="gelar" class="form-control" value="{{ old('gelar') }}"
                                                    placeholder="Contoh: S.Kom." />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="surat-section" data-section="SPM">
                                <div class="card mb-3 border border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Surat Pengantar Tugas Mata Kuliah</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row gx-3 gy-3">
                                            <div class="col-md-6 form-group">
                                                <label>Mata Kuliah</label>
                                                <select name="kode_mk" class="form-control">
                                                    <option value="">Pilih mata kuliah</option>
                                                    @foreach($mataKuliah as $mk)
                                                        <option value="{{ $mk->kode_mk }}"
                                                            @selected(old('kode_mk') === $mk->kode_mk)>{{ $mk->kode_mk }} -
                                                            {{ $mk->nama_mk }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Tujuan Perusahaan/Instansi</label>
                                                <input name="tujuan_perusahaan" class="form-control"
                                                    value="{{ old('tujuan_perusahaan') }}"
                                                    placeholder="Nama perusahaan / instansi" />
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label>Alamat Perusahaan/Instansi</label>
                                                <input name="alamat_perusahaan" class="form-control"
                                                    value="{{ old('alamat_perusahaan') }}" placeholder="Alamat lengkap" />
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label>Keperluan</label>
                                                <input name="keperluan" class="form-control" value="{{ old('keperluan') }}"
                                                    placeholder="Contoh: mengambil informasi berupa SOP proses perusahaan" />
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>Nama PIC</label>
                                                <input name="nama_pic_perusahaan" class="form-control"
                                                    value="{{ old('nama_pic_perusahaan') }}"
                                                    placeholder="Contoh: Bapak/Ibu Nama" />
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>Jabatan PIC</label>
                                                <input name="jabatan_pic" class="form-control"
                                                    value="{{ old('jabatan_pic') }}" placeholder="Contoh: Kepala Divisi" />
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>Divisi</label>
                                                <input name="divisi_perusahaan" class="form-control"
                                                    value="{{ old('divisi_perusahaan') }}"
                                                    placeholder="Contoh: Marketing" />
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label>Anggota Kelompok Tambahan (NIM, pisahkan dengan koma)</label>
                                                <input id="anggota_text" class="form-control"
                                                    placeholder="2373001,2373002" />
                                            </div>
                                        </div>
                                        <div id="anggota_hidden"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-action d-flex justify-content-end gap-2">
                            <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-success" type="submit"><i class="fa fa-paper-plane mr-1"></i> Ajukan
                                Surat</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('JS')
    <script>
        function toggleSections() {
            const selected = $('#jenis_surat_id option:selected').data('kode');
            $('.surat-section').hide().find(':input').prop('disabled', true);
            if (selected) {
                $('.surat-section[data-section="' + selected + '"]').show().find(':input').prop('disabled', false);
            }
        }

        $('#jenis_surat_id').on('change', toggleSections);
        $('form').on('submit', function () {
            const wrapper = $('#anggota_hidden').empty();
            $('#anggota_text').val().split(',').map(v => v.trim()).filter(Boolean).forEach(function (nim) {
                wrapper.append('<input type="hidden" name="anggota_nomor_induk[]" value="' + nim + '">');
            });
        });
        toggleSections();
    </script>
@endsection