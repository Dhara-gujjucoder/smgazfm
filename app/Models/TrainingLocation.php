<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingLocation extends Model
{
    protected $table = 'training_rooms_management';
    protected $appends = ['full_location'];

    protected $fillable = [
        'is_primary',
        'primary_location_id',
        'title',
        'description',
        'mine_location',
        'capacity',
        'status',
        'is_primary',
        'primary_location_id',
        'created_by',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }


    public function parentLocation()
    {
        return $this->belongsTo(self::class, 'primary_location_id');
    }

    public function subLocations()
    {
        return $this->hasMany(self::class, 'primary_location_id');
    }

    public function getFullLocationAttribute()
    {
        if ($this->is_primary) {
            return $this->title;
        } else {
            $parentTitle = $this->parentLocation ? $this->parentLocation->title : 'N/A';
            return $parentTitle . ' -> ' . $this->title;
        }
    }
}
