<?php

namespace Extensions\TaskBoard\Services;

use Extensions\TaskBoard\Models\Board;
use Extensions\TaskBoard\Models\TaskList;

class BootstrapService
{
    public function seed(): bool
    {
        if (Board::count() === 0) {
            $board = Board::create(['name' => 'Default', 'description' => null]);
            $lists = [
                ['board_id' => $board->id, 'name' => 'To Do', 'position' => 1],
                ['board_id' => $board->id, 'name' => 'Doing', 'position' => 2],
                ['board_id' => $board->id, 'name' => 'Done', 'position' => 3],
            ];
            foreach ($lists as $l) {
                TaskList::create($l);
            }
        }
        return true;
    }
}
