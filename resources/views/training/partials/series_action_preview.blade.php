<div class="series-action-preview">
    @if ($completedCount > 0)
        <div class="series-action-note mb-2">
            <strong>{{ $completedCount }}</strong>
            {{ $completedCount === 1 ? 'meeting is' : 'meetings are' }}
            being completed from all the recurring schedule.
        </div>
        <div class="series-action-meetings mb-3">
            @include('training.partials.recurring_occurrences', [
                'occurrences' => $completedMeetings,
                'readonly' => true,
            ])
        </div>
    @endif

    @if ($action === 'delete' && $acceptedBlockedCount > 0)
        <div class="series-action-note series-action-accepted mb-2">
            <strong>{{ $acceptedBlockedCount }}</strong>
            {{ $acceptedBlockedCount === 1 ? 'meeting cannot' : 'meetings cannot' }}
            be deleted because learners have accepted.
        </div>
        <div class="series-action-meetings mb-3">
            @include('training.partials.recurring_occurrences', [
                'occurrences' => $acceptedBlockedMeetings,
                'readonly' => true,
            ])
        </div>
    @endif

    @if ($meetings->count() > 0)
        <h6 class="fw-semibold mb-2 series-action-heading">
            Recurrence Meetings
            (Below are the meeting(s) which are being
            {{ $action === 'delete' ? 'deleted' : 'Cancelled' }})
        </h6>
        <div class="series-action-meetings">
            @include('training.partials.recurring_occurrences', [
                'occurrences' => $meetings,
                'readonly' => true,
            ])
        </div>
    @else
        <div class="series-action-note series-action-empty mb-2">
            @if ($action === 'delete')
                <strong>Note:</strong> <span class="series-action-note-label">There is nothing to delete in this recurring schedule.</span>
            @else
                <strong>Note:</strong> <span class="series-action-note-label">There is nothing to cancel in this recurring schedule.</span>
            @endif
        </div>
    @endif
</div>
