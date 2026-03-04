<?php

use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('menu');
});

Route::get('/cursos', [CursoController::class, "index"]);
Route::get('/cursos/{id}', [CursoController::class, "show"]);


Route::get('/eventos', function () {
    return view('eventos');
});

Route::get('/biblioteca', function () {
    return view('biblioteca');
});

Route::get('/datas', function () {
    return view('datas');
});

Route::get('/provas', function () {
    return view('provas');
});

Route::get('/fale-conosco', function () {
    return view('faleconosco');
});
