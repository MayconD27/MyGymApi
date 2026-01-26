<?php

use App\Http\Controllers\FichaTreino;
use App\Http\Controllers\Treino;
use App\Http\Controllers\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/fichaTreino', [FichaTreino::class, "index"]);
Route::post('/fichaTreino', [FichaTreino::class, 'show']);
Route::get('/treino', [Treino::class, 'index']);
Route::get('/user', [User::class, 'index']);
Route::get('/user/{id}', [User::class, 'show']);
Route::put('/user/{id}', [User::class, 'update']);
