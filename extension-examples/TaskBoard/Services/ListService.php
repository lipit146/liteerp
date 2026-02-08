<?php

namespace Extensions\TaskBoard\Services;

use Extensions\TaskBoard\Models\TaskList;

class ListService
{
    public function byBoard(int $boardId)
    {
        return TaskList::where('board_id', $boardId)
            ->orderBy('position')
            ->get(['id', 'name', 'position']);
    }
}
