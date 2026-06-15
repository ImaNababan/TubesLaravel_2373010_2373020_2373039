@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Edit User</h4>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.user.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>NIM / NIP</label>
                                    <input type="text" name="nomor_induk" class="form-control" maxlength="10" value="{{ old('nomor_induk', $user->nomor_induk) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <input type="password" name="password" class="form-control" minlength="8" placeholder="Biarkan kosong jika tidak diubah">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role_id" class="form-control" required>
                                        @foreach($roles as $r)
                                            <option value="{{ $r->id }}" {{ (int) old('role_id', $user->role_id) === $r->id ? 'selected' : '' }}>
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
                                            <option value="{{ $p->kode_prodi }}" {{ old('kode_prodi', $user->kode_prodi) === $p->kode_prodi ? 'selected' : '' }}>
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
                                        <option value="aktif" {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="tidak_aktif" {{ old('status', $user->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Jika role/prodi diganti, jabatan lama (Kaprodi/TU/Manajer) otomatis diakhiri dan dicatat sebagai riwayat, lalu jabatan baru dibuat sesuai data ini.
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.user.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            @if($user->jabatanProdi->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Riwayat Jabatan</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Jabatan</th>
                                <th>Prodi</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->jabatanProdi->sortByDesc('tanggal_mulai') as $jp)
                                <tr>
                                    <td>{{ $jp->jabatan }}</td>
                                    <td>{{ $jp->kode_prodi }}</td>
                                    <td>{{ $jp->tanggal_mulai?->format('d M Y') }}</td>
                                    <td>{{ $jp->tanggal_selesai?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($jp->status === 'aktif')
                                            <span class="badge-status badge-status-disetujui">Aktif</span>
                                        @else
                                            <span class="badge-status badge-status-ditolak">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
