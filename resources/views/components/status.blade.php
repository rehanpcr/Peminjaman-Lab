@props(['status'])
<span class="badge status-{{ $status->value }}">{{ $status->label() }}</span>
