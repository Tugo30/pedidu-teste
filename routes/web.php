<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Services\CepService;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('customers', CustomerController::class);

Route::get('/cep/{cep}', [CustomerController::class, 'buscarCep'])->name('cep.buscar');
