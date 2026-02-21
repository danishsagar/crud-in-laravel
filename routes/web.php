<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('partial.create');
});

Route::get("/register", [App\Http\Controllers\AuthController::class, "registerForm"]);
Route::post("/register", [App\Http\Controllers\AuthController::class, "register"]);
Route::get("/login", [App\Http\Controllers\AuthController::class, "loginForm"]);
Route::post("/login", [App\Http\Controllers\AuthController::class, "login"]);
// Route::get("/dashboard", [App\Http\Controllers\AuthController::class, "dashboard"]);

Route::post("/logout", [AuthController::class, "logout"]);

Route::get('/notes/create', [App\Http\Controllers\NoteController::class, 'create']); 
Route::post('/notes', [App\Http\Controllers\NoteController::class, 'store']);        
Route::get('/dashboard', [App\Http\Controllers\NoteController::class, 'index']); 
Route::put('/notes/{id}', [App\Http\Controllers\NoteController::class, 'update']);
Route::delete('/notes/{id}', [App\Http\Controllers\NoteController::class, 'destroy']);
Route::get('/notes/{id}/edit', [App\Http\Controllers\NoteController::class, 'edit']);