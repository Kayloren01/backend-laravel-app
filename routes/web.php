<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/galery/{name}', [MainController::class, 'show_image']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'create'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
}); 
 
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('logout');

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/contacts', function () {
    $contactsData = [
        'Телефон' => '+7 (999) 123-45-67',
        'Email' => 'ne_scam@yandex.ru',
        'Адрес' => 'г. Москва, ул. Пушкина, д. Колотушкина',
        'График работы' => '24/7',
    ];

    return view('pages.contacts', ['contacts' => $contactsData]);
});

Route::resource('articles', ArticleController::class);
