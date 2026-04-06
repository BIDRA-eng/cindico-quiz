<?php

use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Jib l-as'ila (Public)
Route::get('/questions', [QuizController::class, 'getQuestions']);