<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\ReplyVoteController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\ThreadVoteController;
use App\Http\Controllers\UserProfileController;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function (): View {
    $communities = Category::query()->orderBy('name')->get()->keyBy('name');
    $requestedAuthMode = request()->query('auth');
    $authOpen = in_array($requestedAuthMode, ['login', 'register'], true);
    $authMode = $authOpen ? $requestedAuthMode : 'login';

    return view('welcome', compact('communities', 'authMode', 'authOpen'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', function (): RedirectResponse {
        return redirect()->route('home', ['auth' => 'register']);
    })->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', function (): RedirectResponse {
        return redirect()->route('home', ['auth' => 'login']);
    })->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::resource('threads', ThreadController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth')
    ->where(['thread' => '[0-9]+']);

Route::get('/users/{user}', [UserProfileController::class, 'show'])
    ->whereNumber('user')
    ->name('users.show');

Route::resource('categories', CategoryController::class)
    ->only(['index', 'show'])
    ->names(['index' => 'categories.browse'])
    ->where(['category' => '[0-9]+']);

Route::resource('tags', TagController::class)
    ->only(['index', 'show'])
    ->where(['tag' => '[0-9]+']);

Route::middleware('auth')->group(function () {
    Route::post('/threads/{thread}/votes', [ThreadVoteController::class, 'store'])
        ->whereNumber('thread')
        ->name('threads.votes.store');
});

Route::scopeBindings()->group(function () {
    Route::middleware('auth')->group(function () {
        Route::resource('threads.replies', ReplyController::class)
            ->only(['store', 'update', 'destroy']);

        Route::post('/threads/{thread}/replies/{reply}/votes', [ReplyVoteController::class, 'store'])
            ->where(['thread' => '[0-9]+', 'reply' => '[0-9]+'])
            ->name('threads.replies.votes.store');
    });
});
