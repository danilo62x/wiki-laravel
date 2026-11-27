<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Central de ajuda (navbar + rodapé) ──────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/espaco/{slug}', [SiteController::class, 'space'])->name('space');
Route::get('/pagina/{slug}', [SiteController::class, 'page'])->name('page');
Route::get('/busca', [SiteController::class, 'search'])->name('search');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Área editorial (sidebar + topbar, auth-gated mock) ──────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/paginas', [AppController::class, 'pages'])->name('app.pages');
    Route::get('/app/paginas/{id}', [AppController::class, 'pageEditor'])->name('app.page-editor');
    Route::get('/app/espacos', [AppController::class, 'spaces'])->name('app.spaces');
    Route::get('/app/comentarios', [AppController::class, 'comments'])->name('app.comments');
    Route::get('/app/revisoes', [AppController::class, 'reviews'])->name('app.reviews');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
