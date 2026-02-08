<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $board = DB::table('task_boards')->where('name', 'Default')->first();
        if (!$board) {
            $boardId = DB::table('task_boards')->insertGetId([
                'name' => 'Default',
                'description' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $boardId = $board->id;
        }

        $lists = [
            ['name' => 'To Do', 'position' => 1],
            ['name' => 'Doing', 'position' => 2],
            ['name' => 'Done', 'position' => 3],
        ];
        foreach ($lists as $l) {
            $exists = DB::table('task_lists')
                ->where('board_id', $boardId)
                ->where('name', $l['name'])
                ->first();
            if (!$exists) {
                DB::table('task_lists')->insert([
                    'board_id' => $boardId,
                    'name' => $l['name'],
                    'position' => $l['position'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $todoListId = DB::table('task_lists')
            ->where('board_id', $boardId)
            ->where('name', 'To Do')
            ->value('id');

        if ($todoListId) {
            $welcome = DB::table('task_cards')
                ->where('list_id', $todoListId)
                ->where('title', 'Welcome to TaskBoard')
                ->first();
            if (!$welcome) {
                $cardId = DB::table('task_cards')->insertGetId([
                    'list_id' => $todoListId,
                    'title' => 'Welcome to TaskBoard',
                    'description' => 'Create, move and comment on tasks.',
                    'assignee_id' => null,
                    'due_at' => null,
                    'position' => 1,
                    'status' => 'todo',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('task_comments')->insert([
                    'card_id' => $cardId,
                    'user_id' => null,
                    'content' => 'This is your first task. Click to add more details.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        $boardId = DB::table('task_boards')->where('name', 'Default')->value('id');
        if ($boardId) {
            $todoListId = DB::table('task_lists')
                ->where('board_id', $boardId)
                ->where('name', 'To Do')
                ->value('id');
            if ($todoListId) {
                $cardId = DB::table('task_cards')
                    ->where('list_id', $todoListId)
                    ->where('title', 'Welcome to TaskBoard')
                    ->value('id');
                if ($cardId) {
                    DB::table('task_comments')->where('card_id', $cardId)->delete();
                    DB::table('task_cards')->where('id', $cardId)->delete();
                }
            }
            DB::table('task_lists')->where('board_id', $boardId)->whereIn('name', ['To Do', 'Doing', 'Done'])->delete();
            DB::table('task_boards')->where('id', $boardId)->delete();
        }
    }
};
