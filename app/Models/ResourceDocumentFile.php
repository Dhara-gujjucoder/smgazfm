<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceDocumentFile extends Model
{
    protected $fillable = [
        'resource_document_id',
        'file_name',
        'file_path',
        'file_mime',
        'file_size',
        'file_type',
    ];
}
