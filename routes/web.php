<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ServiceController;


Route::get('/service_form', [ServiceController::class, 'form'])->name('service.request');