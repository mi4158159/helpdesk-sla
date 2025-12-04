<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/store', [TicketController::class, 'store'])->name('tickets.store');
Route::post('/ticket/{id}/done', [TicketController::class, 'markAsDone'])->name('tickets.done');
Route::delete('/ticket/{id}', [TicketController::class, 'destroy'])->name('tickets.destroy');