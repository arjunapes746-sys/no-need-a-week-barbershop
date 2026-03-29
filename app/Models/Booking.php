<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Daftarkan semua kolom agar Laravel mengizinkan penyimpanan data
    protected $fillable = [
        'customer_name', 
        'phone_number', 
        'service_name', 
        'appointment_date', 
        'barber_name'
    ];
}