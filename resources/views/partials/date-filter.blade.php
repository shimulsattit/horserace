{{-- Shared date filter for the schedule pages and the homepage
     "Today & Upcoming Races" section.
     Params: $filterRoute (route name), $selectedDate (?Carbon),
     $dateOptions (collection of Carbon), $today (Carbon),
     $anchor (optional fragment to scroll back to), $pickerId. --}}
@php
    $anchorSuffix = !empty($anchor) ? '#'.$anchor : '';
    $pickerId = $pickerId ?? 'schedule-date';
@endphp
<div class="date-filter" aria-label="Filter racing by date">
    <div class="date-filter-days">
        <a class="date-chip {{ !$selectedDate ? 'date-chip-active' : '' }}" href="{{ route($filterRoute) }}{{ $anchorSuffix }}">All upcoming</a>
        @foreach ($dateOptions as $option)
            @php
                $isActive = $selectedDate && $selectedDate->toDateString() === $option->toDateString();
                $label = $option->isSameDay($today) ? 'Today'
                    : ($option->isSameDay($today->copy()->addDay()) ? 'Tomorrow' : $option->format('D j M'));
            @endphp
            <a class="date-chip {{ $isActive ? 'date-chip-active' : '' }}"
               @if ($isActive) aria-current="date" @endif
               href="{{ route($filterRoute, ['date' => $option->toDateString()]) }}{{ $anchorSuffix }}">
                <span class="date-chip-label">{{ $label }}</span>
                <span class="date-chip-sub">{{ $option->format('j M') }}</span>
            </a>
        @endforeach
    </div>
    <form class="date-picker" method="get" action="{{ route($filterRoute) }}{{ $anchorSuffix }}">
        <label for="{{ $pickerId }}">Pick a date</label>
        <input type="date" id="{{ $pickerId }}" name="date"
               value="{{ $selectedDate?->toDateString() }}">
        <button class="btn btn-primary date-picker-btn" type="submit">Show</button>
        @if ($selectedDate)
            <a class="date-clear" href="{{ route($filterRoute) }}{{ $anchorSuffix }}">Clear date</a>
        @endif
    </form>
</div>
