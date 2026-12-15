@props(['priority'])

@php

    $priorityEnum = $priority instanceof App\Enums\ComplaintPriority
        ? $priority
        : App\Enums\ComplaintPriority::tryFrom((string) $priority);

@endphp

@if($priorityEnum)

    <span {{ $attributes->class([
        'badge',
        'priority-' . $priorityEnum->value
    ]) }}>

        <i class="bi bi-flag me-1"></i>

        {{ $priorityEnum->label() }}

    </span>

@else

    <span class="badge status-withdrawn">

        Not Specified

    </span>

@endif