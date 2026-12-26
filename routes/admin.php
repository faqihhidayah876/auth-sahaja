<?php

use App\Http\Controllers\Admin\AuditLogsController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/clients', [ClientsController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientsController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientsController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientsController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientsController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientsController::class, 'destroy'])->name('clients.destroy');
    Route::post('/clients/{client}/toggle', [ClientsController::class, 'toggle'])->name('clients.toggle');
    Route::post('/clients/{client}/regenerate-secret', [ClientsController::class, 'regenerateSecret'])->name('clients.regenerate-secret');

    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle', [UsersController::class, 'toggle'])->name('users.toggle');
    Route::post('/users/{user}/promote', [UsersController::class, 'promote'])->name('users.promote');
    Route::post('/users/{user}/demote', [UsersController::class, 'demote'])->name('users.demote');

    Route::get('/audit-logs', [AuditLogsController::class, 'index'])->name('audit-logs.index');
});

