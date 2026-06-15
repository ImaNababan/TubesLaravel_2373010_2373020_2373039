@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h4 class="page-title">Kelola Mata Kuliah</h4>
                <a href="{{ route('admin.matkul.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Tambah Mata Kuliah
                </a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-header">
                    <form method="GET" class="form-inline">
                        <select name="kode_prodi" class="form-control mr-2" onchange="this.form.submit()">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($prodiList as $p)
                                <option value="{{ $p->kode_prodi }}" {{ request('kode_prodi') === $p->kode_prodi ? 'selected' : '' }}>
                                    {{ $p->nama_prodi }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>Prodi</th>
                                <th>SKS</th>
                                <th>Semester</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($matkul as $item)
                                <tr>
                                    <td><span class="badge badge-secondary">{{ $item->kode_mk }}</span></td>
                                    <td>{{ $item->nama_mk }}</td>
                                    <td>{{ $item->programStudi->nama_prodi ?? '-' }}</td>
                                    <td>{{ $item->sks }}</td>
                                    <td>{{ $item->semester }}</td>
                                    <td>
                                        <a href="{{ route('admin.matkul.edit', $item) }}" class="btn btn-info btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.matkul.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">Belum ada data mata kuliah.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $matkul->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
