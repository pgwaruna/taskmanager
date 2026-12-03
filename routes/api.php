<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Task Manager API',
        'status' => 'ok',
    ]);
});
