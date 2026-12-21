@php
    if ((int) ($training->training_type ?? 0) === 1) {
        $locationDisplay = 'Online';
    } else {
        $parentTitle = $training->location?->parentLocation?->title;
        $roomTitle = $training->location?->title;
        $locationDisplay = collect([$parentTitle, $roomTitle])->filter()->implode(' → ') ?: '—';
    }
@endphp

<div class="recurring-current-meeting"
    style="border: 1.5px solid #c8102e; border-radius: 12px; background: #fdf2f4; box-shadow: 0 2px 10px rgba(200,16,46,.08); padding: 16px 18px; margin-bottom: 8px;">
    <div style="font-size: 20px; font-weight: 700; color: #1f2430; line-height: 1.3; margin-bottom: 10px;">
        {{ $training->title }}
    </div>

    <div class="session-meta" style="margin-bottom: 12px; display: flex; flex-wrap: wrap; gap: 12px 18px; font-size: 14px; color: #4b5563;">
        <span class="date"><i class="ti ti-calendar-time"></i>
            {{ $training->scheduled_on ? date('M d, Y', strtotime($training->scheduled_on)) : '—' }}
        </span>
        <span class="time"><i class="ti ti-clock-hour-3"></i>
            @if ($training->scheduled_from && $training->scheduled_to)
                {{ date('h:i A', strtotime($training->scheduled_from)) . ' - ' . date('h:i A', strtotime($training->scheduled_to)) }}
            @else
                —
            @endif
        </span>
        <span class="time"><i class="ti ti-user"></i>{{ $training->creator->name ?? '—' }}</span>
        <span class="make"><i class="{{ training_location_icon_class($training) }}"></i> {{ $locationDisplay }}</span>
    </div>

    <div style="font-size: 14px; color: #374151; line-height: 1.5;">
        <strong style="display: block; margin-bottom: 4px;">Description</strong>
        {{ !empty($training->description) ? $training->description : '—' }}
    </div>
</div>
