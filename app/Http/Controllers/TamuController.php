<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function formtamu()
    {
        return view('formtamu');
    }

    public function simpantamu(Request $request)
    {
        Tamu::create ([
            'Nama_Tamu' => $request->Nama_Tamu,
             'Nomor_Kamar' => $request->Nomor_Kamar,
              'Tanggal_Checkin' => $request->Tanggal_Checkin,
              'Tanggal_Checkout' => $request->Tanggal_Checkout,
              'Status_Pembayaran' => $request->Status_Pembayaran,
              
        ]);

        return "Data Tamu berhasil disimpan!";
    }

    public function daftartamu()
    {
        $data = Tamu::all();
        return view('tamu' , ['tamu' => $data]);
    }
}
