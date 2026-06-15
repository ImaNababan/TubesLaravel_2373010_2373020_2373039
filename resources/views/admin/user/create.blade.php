@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Tambah User</h4>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.user.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>NIM / NIP</label>
                                    <input type="text" name="nomor_induk" class="form-control" maxlength="10" value="{{ old('nomor_induk') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" minlength="8" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role_id" class="form-control" required>
                                        <option value="">-- Pilih Role --</option>
                                        @foreach($roles as $r)
                                            <option value="{{ $r->id }}" {{ (int) old('role_id') === $r->id ? 'selected' : '' }}>
                                                {{ $r->description }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Program Studi</label>
                                    <select name="kode_prodi" class="form-control">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach($prodiList as $p)
                                            <option value="{{ $p->kode_prodi }}" {{ old('kode_prodi') === $p->kode_prodi ? 'selected' : '' }}>
                                                {{ $p->nama_prodi }} ({{ $p->kode_prodi }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Wajib untuk mahasiswa, kaprodi &amp; TU.</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Untuk role Kaprodi dan Tata Usaha, jabatan otomatis mengikuti Program Studi yang dipilih. Manajer Operasional otomatis bertugas untuk semua prodi.
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.user.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
