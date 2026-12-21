<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{

    protected $fillable = ['title', 'image_path', 'alt_text', 'mime_type', 'file_size', 'file_hash'];
    protected $appends = ['created_date','file_size_formatted'];
    //get only date from timestamp
    public function getCreatedDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('d/m/Y').' at '.Carbon::parse($this->created_at)->format('H:i a');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $size = $this->attributes['file_size'] ?? 0;
    
        if ($size >= 1048576) {
            return round($size / 1048576, 2) . ' MB';
        } elseif ($size >= 1024) {
            return round($size / 1024, 2) . ' KB';
        } else {
            return $size . ' bytes';
        }
    }
}
