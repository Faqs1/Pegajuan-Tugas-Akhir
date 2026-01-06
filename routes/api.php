<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;

Route::get('/records', [RecordController::class, 'index']); // ambil history
Route::post('/records', [RecordController::class, 'store']); // simpan input
// (opsional) Route::delete('/records/{id}', [RecordController::class, 'destroy']);
