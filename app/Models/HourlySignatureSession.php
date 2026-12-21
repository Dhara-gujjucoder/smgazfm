<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HourlySignatureSession extends Model
{
    protected $fillable = [
        'employee_number',
        'user_id',
        'facilitator_id',
        'site_id',
        'department_id',
        'validation_method',
        'validation_passed',
        'validation_metadata',
        'status',
        'device_type',
        'ip_address',
        'user_agent',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'validation_passed' => 'boolean',
        'validation_metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function facilitator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'facilitator_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(TrainingLocation::class, 'site_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(ControlledDocumentSignature::class, 'hourly_session_id');
    }
}
