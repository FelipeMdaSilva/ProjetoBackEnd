<?php

use App\Http\Controllers\Api\AgendamentoController;
use App\Http\Controllers\Api\ConsultaController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('login', [TokenController::class, 'store'])->middleware('throttle:5,1')->name('login');

    // No Postman, envie o token recebido no login como Bearer Token para acessar estas rotas.
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [TokenController::class, 'destroy'])->name('logout');
        Route::get('pets', [ConsultaController::class, 'pets'])->name('pets.index');
        Route::get('pets/{id}', [ConsultaController::class, 'pet'])->whereNumber('id')->name('pets.show');
        Route::get('catalogo', [ConsultaController::class, 'catalogo'])->name('catalogo.index');
        Route::get('catalogo/{id}', [ConsultaController::class, 'item'])->whereNumber('id')->name('catalogo.show');
        Route::get('bancadas', [ConsultaController::class, 'bancadas'])->name('bancadas.index');
        // A API permite listar, consultar e criar reservas. A equipe muda o status pelo painel.
        Route::apiResource('agendamentos', AgendamentoController::class)
            ->only(['index', 'show', 'store'])
            ->parameters(['agendamentos' => 'agendamento'])
            ->whereNumber('agendamento');
    });
});
