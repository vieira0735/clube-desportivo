<?php

use App\Http\Controllers\EquipaController;
use App\Http\Controllers\JogadorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('jogadores.index'))->name('inicio');
Route::get('/jogadores', [JogadorController::class, 'index'])->name('jogadores.index');
Route::get('/jogadores/{jogador}', [JogadorController::class, 'show'])->name('jogadores.show');
Route::get('/equipas', [EquipaController::class, 'index'])->name('equipas.index');
Route::get('/equipas/{equipa}', [EquipaController::class, 'show'])->name('equipas.show');

Route::fallback(fn () => abort(404))->name('fallback');
