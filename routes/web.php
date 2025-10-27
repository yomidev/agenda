<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;

Route::get('/groups',[GroupController::class, 'index'])->name('groups.index');
Route::get('/groups/create',[GroupController::class,'create'])->name('groups.create');
Route::post('/groups/store',[GroupController::class, 'store'])->name('groups.store');
Route::get('/groups/edit/{id}',[GroupController::class, 'edit'])->name('groups.edit');
Route::put('/groups/update/{id}',[GroupController::class, 'update'])->name('groups.update');
Route::delete('/groups/delete/{id}', [GroupController::class, 'delete'])->name('groups.delete');
