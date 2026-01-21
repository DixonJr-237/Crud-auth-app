<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (Login, Register, etc.)
Auth::routes();

// Require login for every route inside this group
Route::middleware(['auth'])->group(function () {

    // Redirect the old '/home' path to the projects index
    Route::get('/home', function () {
        return redirect()->route('projects.index');
    });

    // Standard resource routes (Index, Create, Store, etc.)
    // This creates 'projects.index', 'projects.create', etc.
    Route::resource('projects', ProjectController::class);
});
