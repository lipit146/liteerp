<?php

namespace Extensions\TaskBoard\Services;

use Extensions\TaskBoard\Models\Board;

class BoardService
{
    public function list()
    {
        return Board::select('id', 'name')->orderBy('id')->get();
    }
}
