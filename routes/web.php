<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/eyay', 'chat')->name('chat');
Route::post('/chat',[ChatController::class, 'send'])->name('chat.send');
