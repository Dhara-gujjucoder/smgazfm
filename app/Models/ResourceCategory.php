<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceCategory extends Model
{
    protected $fillable = [
        'category',
        'description',
        'status',
        'parent_category_id',
    ];

    /* Start:: relationship */
    public function resourceDocuments()
    {
        return $this->hasMany(ResourceDocument::class, 'resource_category_id', 'id');
    }

    public function resourceDocumentsPublished()
    {
        return $this->hasMany(ResourceDocument::class, 'resource_category_id', 'id')->where('status', 1);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_category_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_category_id');
    }
    /* End:: relationship */
}
