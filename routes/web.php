<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\QuizController;

/*
|--------------------------------------------------------------------------
| LOGIN / SIGNUP
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'signup'])->name('signup');
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/signInAjax', [LoginController::class, 'signInAjax'])->name('signInAjax');
Route::post('/signUpAjax', [LoginController::class, 'signUpAjax'])->name('signUpAjax');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AUTH PROTECTED AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['thirdparty.auth'])->group(function () {

    /*
    |-----------------------------------
    | SATTA GAME HOME (Status 1 users)
    |-----------------------------------
    | URL: /home
    | Example: https://.../public/home
    */
    Route::get('/home', [GameController::class, 'index'])->name('home');


    /*
    |--------------------------------------------------------------------------
    | QUIZ APP (Status 0)
    |--------------------------------------------------------------------------
    | URL: /quiz
    | Example: https://.../public/quiz
    */
    Route::prefix('quiz')->group(function () {

        // Quiz Home
        Route::get('/', [QuizController::class, 'quizList'])->name('quiz');

        // Category
        Route::get('/category', [QuizController::class, 'quiz_category'])->name('quiz_category');

        // Play quiz
        Route::get('/play/{cat}', [QuizController::class, 'play_quiz'])->name('play_quiz');

        // Profile page
        Route::get('/profile', function(){
            return view('quiz.profile');
        })->name('quiz_profile');

        // Terms page
        Route::get('/terms', function(){
            return view('quiz.terms');
        })->name('quiz_terms');

        // Privacy page
        Route::get('/privacy', function(){
            return view('quiz.privacy');
        })->name('quiz_privacy');
    });
});