<?php

namespace Extensions\TaskBoard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Board extends Model
{
    protected $table = 'task_boards';
    protected $fillable = ['name', 'description'];

    public function lists(): HasMany
    {
        return $this->hasMany(TaskList::class, 'board_id');
    }
}
