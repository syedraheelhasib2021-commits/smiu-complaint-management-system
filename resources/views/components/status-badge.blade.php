@props([
    'status',
    'withdrawn' => false,
])

@php

    $statusEnum = $status instanceof App\Enums\ComplaintStatus
        ? $status
        : App\Enums\ComplaintStatus::tryFrom((string) $status);

@endphp

@if($withdrawn)

    <span {{ $attributes->class([
        'badge',
        'status-withdrawn'
    ]) }}>

        <i class="bi bi-dash-circle me-1"></i>

        Withdrawn

    </span>

@elseif($statusEnum)

    <span {{ $attributes->class([
        'badge',
        'status-' . $statusEnum->value
    ]) }}>

        {{ $statusEnum->label() }}

    </span>

@else

    <span {{ $attributes->class([
        'badge',
        'status-withdrawn'
    ]) }}>

        Unknown Status

    </span>

@endif