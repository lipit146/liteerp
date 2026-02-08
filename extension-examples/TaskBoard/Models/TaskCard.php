<?php

namespace Extensions\TaskBoard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskCard extends Model
{
    protected $table = 'task_cards';
    protected $fillable = [
        'list_id',
        'title',
        'description',
        'assignee_id',
        'due_at',
        'position',
        'status'
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function list(): BelongsTo
    {
        return $this->belongsTo(TaskList::class, 'list_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class, 'card_id');
    }
}
