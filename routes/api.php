<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TraderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("/event", [EventController::class,"index"]);
Route::get("/ticket", [TicketController::class,"index"]);
Route::get("/trader", [TraderController::class,"index"]);
Route::get("/event/{id}", [EventController::class,"show"]);

Route::get("/trader/{id}", [TraderController::class,"show"]);
Route::post("/trader/{request}", [TraderController::class, "store"]);
