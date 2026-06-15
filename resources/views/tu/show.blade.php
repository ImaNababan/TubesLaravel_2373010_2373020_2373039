@extends('layout.master')

@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="page-header d-flex justify-content-between">
                    <h4 class="page-title">Buat dan Upload Surat</h4>
                    <a href="{{ route('tu.pengajuan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
                @include('partials.alerts')
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">{{ $pengajuan->jenisSurat->nama_surat }}</div>
                    </div>
                    <div class="card-body">
                        @include('partials.pengajuan-detail', ['pengajuan' => $pengajuan])

                        @if($pengajuan->status_pengajuan === 'disetujui')
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <h6><i class="fa fa-bolt mr-1"></i> Buat PDF Otomatis</h6>
                                    <p class="text-muted small">Surat dibuat otomatis dari data pengajuan.</p>
                                    <form method="POST" action="{{ route('tu.pengajuan.generate', $pengajuan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-group">
                                            <label class="small">Catatan TU <span class="text-muted">(opsional)</span></label>
                                            <textarea name="catatan_tu" class="form-control form-control-sm" rows="2"
                                                placeholder="Tambahkan catatan...">{{ old('catatan_tu') }}</textarea>
                                        </div>
                                        <button class="btn btn-primary btn-sm" type="submit">
                                            <i class="fa fa-file-pdf-o mr-1"></i> Buat PDF Otomatis
                                        </button>
                                    </form>
                                </div>

                                <div class="col-md-1 px-0 d-flex justify-content-center">
                                    <div class="border-left" style="height: 100%;"></div>
                                </div>

                                <div class="col-md-5">
                                    <h6><i class="fa fa-upload mr-1"></i> Upload Manual</h6>
                                    <p class="text-muted small">Upload file PDF yang sudah dibuat secara manual.</p>
                                    <form method="POST" action="{{ route('tu.pengajuan.upload', $pengajuan) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label class="small">File Surat <span class="text-muted">(PDF, maks.
                                                    5MB)</span></label>
                                            <input type="file" name="file_surat"
                                                class="form-control-file @error('file_surat') is-invalid @enderror"
                                                accept=".pdf">
                                            @error('file_surat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="small">Catatan TU <span class="text-muted">(opsional)</span></label>
                                            <textarea name="catatan_tu" class="form-control form-control-sm" rows="2"
                                                placeholder="Tambahkan catatan...">{{ old('catatan_tu') }}</textarea>
                                        </div>
                                        <button class="btn btn-success btn-sm" type="submit">
                                            <i class="fa fa-upload mr-1"></i> Upload Surat
                                        </button>
                                    </form>
                                </div>
                            </div>

                        @elseif($pengajuan->status_pengajuan === 'selesai')
                            <div class="alert alert-success mb-0 mt-3">Surat sudah diupload pada
                                {{ $pengajuan->tanggal_upload?->format('d M Y H:i') }}.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection