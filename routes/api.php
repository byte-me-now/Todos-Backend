<?php

use App\Http\Controllers\Todo\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/todos', TodoController::class);
Route::post('/todos', [TodoController::class, 'store']);
Route::delete('/todos/{todo}', [TodoController::class, 'destroy']);
Route::patch('/todos/{todo}', [TodoController::class, 'update']);
Route::delete('/todos', [TodoController::class, 'destroyAllCompleted']);
