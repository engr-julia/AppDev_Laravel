<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeesController;


Route::get('/employee', [EmployeesController::class, 'index']);
