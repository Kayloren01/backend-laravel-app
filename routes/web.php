<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use App\Models\Article;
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

Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');

Route::middleware(['auth', 'can:create,'.Article::class])->group(function () {
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
});

Route::middleware(['auth', 'can:update,article'])->group(function () {
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
});

Route::delete('articles/{article}', [ArticleController::class, 'destroy'])
    ->middleware(['auth', 'can:delete,article'])
    ->name('articles.destroy');

Route::get('articles/{article}', [ArticleController::class, 'show'])
    ->middleware('record.article.view')
    ->name('articles.show');

Route::post('articles/{article}/comments', [CommentController::class, 'store'])
    ->middleware('auth')
    ->name('comments.store');
Route::middleware('auth')->group(function () {
    Route::get('comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

Route::middleware(['auth', 'can:moderate-comments'])->group(function () {
    Route::get('comments/moderation', [CommentController::class, 'moderation'])->name('comments.moderation');
    Route::patch('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::patch('comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
});
