<?php

use Illuminate\Support\Facades\Route;
use Extensions\TaskBoard\Http\Controllers\Api\TaskBoardController;

Route::prefix('/api/task-board')->middleware(['isLogged', 'app.language'])->group(function () {
    Route::get('/boards', [TaskBoardController::class, 'boards']);
    Route::get('/boards/{id}/lists', [TaskBoardController::class, 'lists']);
    Route::get('/lists/{id}/cards', [TaskBoardController::class, 'cards']);
    Route::post('/cards', [TaskBoardController::class, 'createCard']);
    Route::put('/cards/{id}', [TaskBoardController::class, 'updateCard']);
    Route::post('/cards/{id}/comments', [TaskBoardController::class, 'comment']);
    Route::get('/cards/{id}/comments', [TaskBoardController::class, 'comments']);
    Route::post('/bootstrap', [TaskBoardController::class, 'bootstrap']);
});
