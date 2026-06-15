@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h4 class="page-title">Kelola User</h4>
                <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Tambah User
                </a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-header">
                    <form method="GET" class="form-inline">
                        <input type="text" name="search" class="form-control mr-2" placeholder="Cari nama, email, atau NIM/NIP" value="{{ request('search') }}">
                        <select name="role" class="form-control mr-2" onchange="this.form.submit()">
                            <option value="">-- Semua Role --</option>
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>
                                    {{ $r->description }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIM/NIP</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Prodi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $item)
                                <tr>
                                    <td>{{ $item->nomor_induk }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td><span class="badge badge-secondary">{{ $item->role?->description ?? '-' }}</span></td>
                                    <td>{{ $item->programStudi?->nama_prodi ?? '-' }}</td>
                                    <td>
                                        @if($item->status === 'aktif')
                                            <span class="badge-status badge-status-disetujui">Aktif</span>
                                        @else
                                            <span class="badge-status badge-status-ditolak">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.user.edit', $item) }}" class="btn btn-info btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        @if($item->id !== auth()->id())
                                            <form action="{{ route('admin.user.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">Tidak ada data user.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
