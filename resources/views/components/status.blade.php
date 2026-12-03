@props(['status'])
@php
    $dot = match ($status->value) {
        'pending' => 'pending',
        'disetujui' => 'approved',
        'ditolak' => 'rejected',
        'pending_batal' => 'cancelling',
        default => 'neutral',
    };
@endphp
<span class="badge booking-status status-{{ $status->value }}">
    <img class="status-dot" src="{{ asset('assets/figma/status/'.$dot.'.svg') }}" alt="">
    {{ $status->label() }}
</span>
