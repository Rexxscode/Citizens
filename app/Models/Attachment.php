<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    protected $fillable = [
        'filename',
        'original_name',
        'path',
        'url',
        'type',
        'size',
        'mime_type',
        'description',
        'attachable_id',
        'attachable_type',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }
}
