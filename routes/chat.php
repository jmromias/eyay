<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'chat');
Route::post('/chat', [ChatController::class, 'send']);