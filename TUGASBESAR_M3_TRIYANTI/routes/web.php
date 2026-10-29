<?php

use App\Http\Controllers\BahanPembersihController;
use Illuminate\Support\Facades\Route;

Route::resource('bahan-pembersih', BahanPembersihController::class);
Route::get('/', function () {
    return view('welcome');
});
