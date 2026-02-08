<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('extensions')->updateOrInsert(
            ['name' => 'Task Board'],
            [
                'name' => 'Task Board',
                'version' => '0.1.0',
                'directory' => 'TaskBoard',
                'status' => true,
                'author' => 'LiteERP',
                'email' => null,
                'support_version' => '12.x',
                'description' => 'Kanban-like task board with comments.',
                'verified' => true,
                'icon' => 'bi bi-kanban',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('extensions')->where('name', 'Task Board')->delete();
    }
};
