@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h4 class="page-title">Kelola Program Studi</h4>
                <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Tambah Prodi
                </a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode Prodi</th>
                                <th>Nama Prodi</th>
                                <th>Jenjang</th>
                                <th>Jumlah User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prodi as $item)
                                <tr>
                                    <td><span class="badge badge-secondary">{{ $item->kode_prodi }}</span></td>
                                    <td>{{ $item->nama_prodi }}</td>
                                    <td>{{ $item->jenjang }}</td>
                                    <td>{{ $item->users()->count() }}</td>
                                    <td>
                                        <a href="{{ route('admin.prodi.edit', $item) }}" class="btn btn-info btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.prodi.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program studi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data program studi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $prodi->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
