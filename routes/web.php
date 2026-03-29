<?php

use Illuminate\Support\Facades\Route;
// Tambahkan baris ini untuk memanggil Controller yang sudah kamu buat
use App\Http\Controllers\BookingController; 

Route::get('/', function () {
    return view('index'); // Mengarahkan ke resources/views/index.blade.php
});

// Tambahkan baris ini agar form booking bisa mengirim data ke database
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');