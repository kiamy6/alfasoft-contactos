<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::redirect('/', '/contacts');

Route::resource('contacts', ContactController::class);
