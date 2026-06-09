<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassroomAttachment extends Model
{
    protected $fillable = [
        'classroom_post_id',
        'name',
        'file_path',
        'mime',
        'size',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ClassroomPost::class, 'classroom_post_id');
    }
}
