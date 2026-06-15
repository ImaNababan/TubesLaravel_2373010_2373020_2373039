@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header"><h4 class="page-title">Notifikasi</h4></div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    @forelse($notifikasi as $item)
                        <div class="d-flex align-items-start justify-content-between border-bottom py-3">
                            <div>
                                <h5 class="mb-1 {{ $item->dibaca_at ? 'text-muted' : 'font-weight-bold' }}">{{ $item->judul }}</h5>
                                <p class="mb-1">{{ $item->pesan }}</p>
                                <small class="text-muted">{{ $item->created_at->format('d M Y H:i') }}</small>
                            </div>
                            @if(!$item->dibaca_at)
                                <form method="POST" action="{{ route('notifikasi.read', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-center text-muted mb-0">Belum ada notifikasi.</p>
                    @endforelse
                    <div class="mt-3">{{ $notifikasi->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
