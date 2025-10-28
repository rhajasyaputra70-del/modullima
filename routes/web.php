<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TamuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

route::get('/form' , [MahasiswaController::class, 'form']);
route::post('/simpan' , [MahasiswaController::class, 'simpan']);
route::get('/daftar-mahasiswa' , [MahasiswaController::class, 'daftar']);

route::get('/formtamu' , [TamuController::class, 'formtamu']);
route::post('/simpantamu' , [TamuController::class, 'simpantamu']);
route::get('/daftar-tamu' , [TamuController::class, 'daftartamu']);