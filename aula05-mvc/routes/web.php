<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema Único de Transportes Escolares (SUTE)';
});

Route::get('/contato', function () {
    return view('contato');
});
