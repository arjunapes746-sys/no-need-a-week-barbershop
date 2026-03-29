<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking; // Panggil model Booking

class BookingController extends Controller
{
   public function store(Request $request) {
    $request->validate([
        'customer_name' => 'required',
        'phone_number' => 'required',
        'service_name' => 'required',
        'appointment_date' => 'required|date',
        'barber_name' => 'required',
    ]);

    \App\Models\Booking::create($request->all());

    return response()->json(['success' => true, 'message' => 'Booking Berhasil!']);
}
}