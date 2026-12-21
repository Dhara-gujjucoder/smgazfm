<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocumentCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'sort_order',
        'status',
        'default_owner_id',
        'default_review_cycle',
        'default_audience',
        'created_by',
    ];

    public const CARD_STYLES = [
        ['c-red', 'ti-file-text'],
        ['c-orange', 'ti-shield-check'],
        ['c-indigo', 'ti-users'],
        ['c-blue', 'ti-layout-grid'],
        ['c-green', 'ti-file-description'],
        ['c-teal', 'ti-book'],
    ];

    public const AUDIENCE_OPTIONS = [
        'all_employees' => 'All employees',
        'all_salaried_employees' => 'All salaried employees',
        'all_hourly_employees' => 'All hourly employees',
        'all_contractors' => 'All contractors',
        'all_admin_users' => 'All admin users',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ControlledDocument::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function defaultOwner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'default_owner_id');
    }

    public function cardColorClass(): string
    {
        return self::CARD_STYLES[($this->id - 1) % count(self::CARD_STYLES)][0];
    }

    public function cardIcon(): string
    {
        return self::CARD_STYLES[($this->id - 1) % count(self::CARD_STYLES)][1];
    }
}
