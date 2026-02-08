<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web'])->group(function () {
    Route::get('/dashboard/task-board', function () {
        return view('TaskBoard::index');
    });
});
