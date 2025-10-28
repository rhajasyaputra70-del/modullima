<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';
    
    protected $fillable = ['Nama_Tamu', 'Nomor_Kamar', 'Tanggal_Checkin', 'Tanggal_Checkout' , 'Status_Pembayaran'];
}
