<?php

namespace Extensions\TaskBoard\Services;

use Extensions\TaskBoard\Models\TaskComment;

class CommentService
{
    public function listByCard(int $cardId)
    {
        return TaskComment::where('card_id', $cardId)
            ->orderBy('id', 'desc')
            ->get(['id', 'user_id', 'content', 'created_at']);
    }

    public function create(int $cardId, ?int $userId, string $content)
    {
        return TaskComment::create([
            'card_id' => $cardId,
            'user_id' => $userId,
            'content' => $content,
        ]);
    }
}
