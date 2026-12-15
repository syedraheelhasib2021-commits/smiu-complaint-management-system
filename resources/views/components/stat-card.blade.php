@props([
    'label',
    'value',
    'icon' => 'bi-bar-chart',
    'color' => 'purple',
    'description' => null,
])

<div {{ $attributes->class(['stat-card']) }}>

    <div class="d-flex align-items-start
                justify-content-between gap-3">

        <div class="overflow-hidden">

            <div class="stat-label mb-2">
                {{ $label }}
            </div>

            <div class="stat-value text-break">

                {{ is_numeric($value)
                    ? number_format($value)
                    : $value }}

            </div>

        </div>

        <span class="stat-icon icon-{{ $color }}">

            <i class="bi {{ $icon }}"></i>

        </span>

    </div>

    @if($description)

        <div class="small portal-muted mt-3">
            {{ $description }}
        </div>

    @endif

</div>