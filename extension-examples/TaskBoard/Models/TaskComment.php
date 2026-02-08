<?php

namespace Extensions\TaskBoard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskComment extends Model
{
    protected $table = 'task_comments';
    protected $fillable = [
        'card_id',
        'user_id',
        'content'
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(TaskCard::class, 'card_id');
    }
}
