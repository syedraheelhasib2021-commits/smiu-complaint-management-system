@props(['histories'])

@if($histories->isEmpty())

    <x-empty-state
        title="No complaint history"
        message="Complaint activity will appear here."
        icon="bi-clock-history" />

@else

    <div class="timeline">

        @foreach($histories as $history)

            <article class="timeline-item">

                <span class="timeline-marker"
                      aria-hidden="true">
                </span>

                <div class="d-flex flex-wrap
                            align-items-center gap-2 mb-2">

                    <h3 class="h6 mb-0">

                        {{ $history->eventLabel() }}

                    </h3>

                    <x-status-badge
                        :status="$history->new_status"
                        :withdrawn="$history->event === 'withdrawn'" />

                </div>

                <div class="small portal-muted mb-2">

                    <i class="bi bi-clock me-1"></i>

                    {{ $history->created_at->format('d M Y, h:i A') }}

                    <span class="mx-1">•</span>

                    {{ $history->actor?->name ?? 'System' }}

                </div>

                @if($history->notes)

                    <p class="portal-muted mb-0 text-break"
                       style="white-space: pre-wrap;">{{ $history->notes }}</p>

                @endif

            </article>

        @endforeach

    </div>

@endif