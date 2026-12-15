<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\ItemCatalogoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\TutorController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/agendamentos');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

// O middleware auth exige uma sessão autenticada para acessar o painel.
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('tutores', TutorController::class)->parameters(['tutores' => 'tutor'])->whereNumber('tutor');
    // O resource liga as rotas do CRUD ao controller. GET /pets chama index e POST /pets chama store.
    Route::resource('pets', PetController::class)->whereNumber('pet');
    Route::resource('catalogo', ItemCatalogoController::class)->parameters(['catalogo' => 'item'])->whereNumber('item');
    Route::get('agendamentos/horarios-ocupados', [AgendamentoController::class, 'horariosOcupados'])
        ->name('agendamentos.horarios-ocupados');

    Route::resource('agendamentos', AgendamentoController::class)
        ->except('destroy')
        ->parameters(['agendamentos' => 'agendamento'])
        ->whereNumber('agendamento');
});
