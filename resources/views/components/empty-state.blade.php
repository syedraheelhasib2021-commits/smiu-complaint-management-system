@props([
    'title' => 'No records found',
    'message' => 'There are currently no records to display.',
    'icon' => 'bi-inbox',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div {{ $attributes->class(['empty-state']) }}>

    <i class="bi {{ $icon }} d-block mb-3"></i>

    <h3 class="h5">{{ $title }}</h3>

    <p class="portal-muted mb-3">

        {{ $message }}

    </p>

    @if($actionUrl && $actionLabel)

        <a href="{{ $actionUrl }}"
           class="btn btn-portal">

            {{ $actionLabel }}

        </a>

    @endif

</div>