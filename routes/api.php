<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* ─── PUBLIC ENDPOINTS (Landing Page React) ─── */
Route::prefix('v1')->group(function () {
    // Auth
    Route::post('/login',  [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Berita & Pengumuman
    Route::get('/berita',             [PublicController::class, 'berita']);
    Route::get('/berita/{slug}',      [PublicController::class, 'beritaDetail']);
    Route::get('/pengumuman',         [PublicController::class, 'pengumuman']);

    // Guru & Profil
    Route::get('/guru',               [PublicController::class, 'guru']);
    Route::get('/profil-sekolah',     [PublicController::class, 'profilSekolah']);
    Route::get('/kalender',           [PublicController::class, 'kalender']);

    // Global Search
    Route::get('/search',             [PublicController::class, 'search']);

    /* ─── AUTHENTICATED API (optional for future use) ─── */
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn(Request $r) => $r->user());
    });
});
