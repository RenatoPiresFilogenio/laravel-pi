<?php

use App\Http\Controllers\authUserController;
use App\Http\Controllers\CreateUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/cadastroUsuario', function () {
    return view('cadastroUsuario');
})->name('cadastroUsuario');

Route::post('/cadastro', [CreateUserController::class, 'createUser'])
    ->name('createUser');
