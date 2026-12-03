<?php

use Illuminate\Support\Facades\Route;
use app\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/siswa', [SiswaController::class, 'index']);

Route::get('/siswa/tambah',[SiswaController::class, 'create']);
