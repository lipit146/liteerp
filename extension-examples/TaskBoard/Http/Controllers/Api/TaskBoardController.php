<?php

namespace Extensions\TaskBoard\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Extensions\TaskBoard\Services\BoardService;
use Extensions\TaskBoard\Services\ListService;
use Extensions\TaskBoard\Services\CardService;
use Extensions\TaskBoard\Services\CommentService;
use Extensions\TaskBoard\Services\BootstrapService;

class TaskBoardController
{
    public function boards(BoardService $svc)
    {
        $data = $svc->list();
        return response()->json(['message' => ['data' => $data]]);
    }

    public function lists(string $boardId, ListService $svc)
    {
        $data = $svc->byBoard((int)$boardId);
        return response()->json(['message' => ['data' => $data]]);
    }

    public function cards(string $listId, CardService $svc)
    {
        $data = $svc->byList((int)$listId);
        return response()->json(['message' => ['data' => $data]]);
    }

    public function createCard(Request $request, CardService $svc)
    {
        $payload = $request->only(['title', 'description', 'list_id', 'due_at']);
        $card = $svc->create($payload);
        return response()->json(['message' => ['data' => $card]]);
    }

    public function updateCard(string $id, Request $request, CardService $svc)
    {
        $payload = $request->only(['title', 'description', 'list_id', 'status', 'due_at', 'position']);
        $card = $svc->update((int)$id, $payload);
        return response()->json(['message' => ['data' => $card]]);
    }

    public function comment(string $id, Request $request, CommentService $svc)
    {
        $payload = $request->only(['content']);
        $comment = $svc->create(
            (int)$id,
            Auth::guard('sanctum')->id() ?? Auth::id(),
            (string)($payload['content'] ?? '')
        );
        return response()->json(['message' => ['data' => $comment]]);
    }

    public function comments(string $id, CommentService $svc)
    {
        $data = $svc->listByCard((int)$id);
        return response()->json(['message' => ['data' => $data]]);
    }

    public function bootstrap(BootstrapService $svc)
    {
        $status = $svc->seed();
        return response()->json(['message' => ['status' => $status]]);
    }
}
