<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/solucoes', [PageController::class, 'solucoes'])->name('solucoes');
Route::get('/solucoes/{slug}', [PageController::class, 'produto'])->name('produto');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/sobre', [PageController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PageController::class, 'contato'])->name('contato');

// URLs antigas/alternativas → página certa (evita conteúdo duplicado no Google)
Route::permanentRedirect('/produtos', '/solucoes');
Route::permanentRedirect('/portifolio', '/portfolio');
