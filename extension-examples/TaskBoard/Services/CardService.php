<?php

namespace Extensions\TaskBoard\Services;

use Extensions\TaskBoard\Models\TaskCard;

class CardService
{
    public function byList(int $listId)
    {
        return TaskCard::where('list_id', $listId)
            ->orderBy('position')
            ->get(['id', 'title', 'description', 'status', 'due_at']);
    }

    public function create(array $payload)
    {
        return TaskCard::create([
            'title' => $payload['title'] ?? '',
            'description' => $payload['description'] ?? '',
            'list_id' => (int)($payload['list_id'] ?? 0),
            'due_at' => $payload['due_at'] ?? null,
            'status' => 'todo',
            'position' => 0,
        ]);
    }

    public function update(int $id, array $payload)
    {
        $card = TaskCard::findOrFail($id);
        $card->update($payload);
        return $card;
    }
}
