<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/eyay', 'chat')->name('chat');

//the chat.js will send the prompt/message in here and it will route going to ChatController
Route::post('/chat',[ChatController::class, 'send'])->name('chat.send');
