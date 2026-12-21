<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\TaskManagement;
use Illuminate\Database\Eloquent\Model;

class TaskTrainingCertificate extends Model
{
    protected $table = 'task_training_certificates';
    protected $guarded = [];
    protected $appends = ['status_text', 'row_class'];

    public function training()
    {
        return parent::belongsTo(TrainingSchedule::class, 'training_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getStatusTextAttribute()
    {
        $statusData = [
            1 => 'Valid',
            2 => 'Expire in this month',
            3 => 'Expire in next month',
            4 => 'Expired',
            5 => 'Never Expire',
            6 => 'Archived',
        ];

        return $statusData[(int) $this->status] ?? 'Unknown';
    }


    protected static function booted()
    {
        static::saving(function ($certificate) {
            if ((int) $certificate->status === 6) {
                return;
            }
            $certificate->status = self::calculateStatus($certificate->expiry_date);
        });
    }

    public static function calculateStatus($expiryDate)
    {
        $today = Carbon::today();


        if (is_null($expiryDate)) {
            return 5; // Never Expire
        }

        $expiryDate = Carbon::parse($expiryDate);

        if ($expiryDate < $today) {
            return 4; // Expired
        }

        $currentMonthStart = $today->copy()->startOfMonth();
        $currentMonthEnd   = $today->copy()->endOfMonth();

        $nextMonthStart = $today->copy()->addMonth()->startOfMonth();
        $nextMonthEnd   = $today->copy()->addMonth()->endOfMonth();

        if ($expiryDate->between($currentMonthStart, $currentMonthEnd)) {
            return 2; // Expiring this month
        }

        if ($expiryDate->between($nextMonthStart, $nextMonthEnd)) {
            return 3; // Expiring next month
        }

        return 1; // Valid
    }

    public function getRowClassAttribute()
    {
        return match ((int) $this->status) {
            1, 5 => 'table-greenbg',
            2 => 'table-orangebg',
            3 => 'table-yellowbg',
            4 => 'table-redbg',
            6 => 'table-graybg',
            default => '',
        };
    }
    public function typeBadge()
    {
        switch ($this->type) {
            case 1: // Active
                return '<span class="typebtn badge-type">Task training</span>';
            case 2: // Deactive
                return '<span class="typebtn badge-type">Digital Task Training</span>';
            case 3: // Unverified
                return '<span class="typebtn badge-type">MSHA Training</span>';
            case 4: // Unverified
                return '<span class="typebtn badge-type">Schedule MSHA</span>';
            case 5:
                return '<span class="typebtn badge-type">Industry Certificate</span>';
            case 6:
                return '<span class="typebtn badge-type">ASARCO Certificate</span>';
            default:
                return '<span class="typebtn badge-type">Unknown</span>';
        }
    }

    public function task_management()
    {
        return $this->belongsTo(TaskManagement::class, 'task_id', 'id');
    }

    public function getTitleAttribute()
    {
        /* Type 6 (ASARCO): template name + location */
        if ((int) ($this->attributes['type'] ?? 0) === 6) {
            return $this->asarcoTitleFromTraining()
                ?? ($this->attributes['title'] ?? '-');
        }

        $originalTitle = trim((string) ($this->attributes['title'] ?? ''));
        if ($originalTitle !== '') {
            return $originalTitle;
        }

        $certType = (int) ($this->attributes['type'] ?? 0);
        $typeLabels = [
            1 => 'New Miner Training',
            2 => 'Annual Refresher Training',
        ];

        /* Type 3 (MSHA Training): title comes from type_id even if a leftover task_id was saved */
        if ($certType === 3 && $this->type_id !== null) {
            return $typeLabels[(int) $this->type_id] ?? '-';
        }

        if ($this->task_id !== null) {
            return $this->task_management?->title ?? '-';
        }

        if ($this->type_id !== null) {
            return $typeLabels[(int) $this->type_id] ?? '-';
        }

        return '-';
    }

    /**
     * Build display title for ASARCO (type 6) certificates: "Template - Room"
     */
    public function asarcoTitleFromTraining(): ?string
    {
        $training = $this->training;
        if (!$training) {
            return null;
        }

        if (!$training->relationLoaded('template') || !$training->relationLoaded('location')) {
            $training->loadMissing(['template', 'location']);
        }

        $templateName = trim((string) ($training->template?->title ?? ''));
        if ($templateName === '') {
            return null;
        }

        if ((int) ($training->training_type ?? 0) === 1) {
            $room = !empty($training->meeting_url) ? $training->meeting_url : 'Online';
            return $templateName . ' - ' . $room;
        }

        $roomTitle = trim((string) ($training->location?->title ?? ''));
        if ($roomTitle !== '') {
            return $templateName . ' - ' . $roomTitle;
        }

        return $templateName;
    }


    // public function getTitleAttribute()
    // {
    //     /* If title exists */
    //     if ($this->title !== null && $this->task_id == null && $this->type_id == null) {
    //         return $this->title;
    //     }
    //     /* If task_id exists */
    //     if ($this->task_id !== null && $this->type_id == null && $this->title == null) {
    //         return $this->task_management?->title;
    //     }
    //     /* If type_id exists */
    //     if ($this->type_id !== null && $this->task_id == null && $this->title == null) {
    //         $types = [
    //             1 => 'New Miner Training',
    //             2 => 'Annual Refresher Training',
    //         ];
    //         return $types[$this->type_id];
    //     }
    //     return '-';
    // }
}
