<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoteController;


Route::get('/lotes-recientes', [LoteController::class, 'recientes']);


Route::get('/lotes-vencidos', [LoteController::class, 'vencidos']);

Route::delete('/lotes/{id}', [LoteController::class, 'eliminarConComentario']);