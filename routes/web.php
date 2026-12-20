<?php
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('booking');
});

Route::post('/book', [AppointmentController::class, 'store'])->name('book.store');
