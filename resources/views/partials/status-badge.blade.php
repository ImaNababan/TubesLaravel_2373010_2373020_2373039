@php
    $map = [
        'menunggu' => 'warning',
        'disetujui' => 'info',
        'ditolak' => 'danger',
        'selesai' => 'success',
    ];
@endphp
<span class="badge badge-{{ $map[$status] ?? 'secondary' }}">{{ $label }}</span>
