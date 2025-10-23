<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Autentifikasi;
use App\Http\Controllers\download;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\NotificationController;

Route::get('/user', function (Request $request) {
    return $request->user();
},200)->middleware('auth:sanctum');


Route::get('/Cek',function(Request $request){
    return response()->json([
        'message' => 'Welcome to the API',
        'status' => 'success'
    ],200);
})
;
Route::post('/send-notification', [NotificationController::class, 'sendNotification']);
Route::get('/cek', [NotificationController::class, 'cekafkir']);
// Route::get('/cek', [NotificationController::class, ' createAyam']);

Route::post('/login',[Autentifikasi::class,'login']);

Route::post('/logout',[Autentifikasi::class,'logout']);
Route::get('/firebase-pdf', [download::class, 'firebasePdf']);
// Route::post('/Tokenfirebase', [firebase::class, 'storeToken']);
