<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingScheduleWaitingList extends Model
{
    protected $table = 'training_schedule_waiting_lists';
    protected $guarded = [];

    // Status constants
    const STATUS_WAITING   = 1;
    const STATUS_PROMOTED  = 2;
    const STATUS_CANCELLED = 3;

    public function schedule()
    {
        return $this->belongsTo(TrainingSchedule::class, 'schedule_id');
    }

    public function learner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_WAITING   => 'Waiting',
            self::STATUS_PROMOTED  => 'Invited',
            self::STATUS_CANCELLED => 'Cancelled',
            default                => 'Unknown',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_WAITING   => 'session-waiting',
            self::STATUS_PROMOTED  => 'session-accepted',
            self::STATUS_CANCELLED => 'session-cancelled',
            default                => '',
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return 'Position ' . (int) $this->position;
    }

    private function formatOrdinal(int $number): string
    {
        if ($number <= 0) {
            return '0';
        }

        $suffix = 'th';
        if (! in_array($number % 100, [11, 12, 13], true)) {
            $suffix = match ($number % 10) {
                1       => 'st',
                2       => 'nd',
                3       => 'rd',
                default => 'th',
            };
        }

        return $number . $suffix;
    }
}
