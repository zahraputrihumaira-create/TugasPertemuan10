<?php
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Add this import

Route::resource('masyarakat', MasyarakatController::class);