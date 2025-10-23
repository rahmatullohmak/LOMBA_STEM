<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{


          private $baseUrl = "https://coba3-bd1b4-default-rtdb.firebaseio.com";

    public function sendNotification(Request $request)
    {
        // Ambil data dari request
        $token = $request->input('token'); // device FCM token
        $title = $request->input('title', 'Default Title');
        $body = $request->input('body', 'Default Body');

        // Buat client Google
        $client = new Client();
        $client->setAuthConfig(storage_path('app/lomba-1f6a1-7f763b671369.json'));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $httpClient = $client->authorize();

        // Project ID dari firebase console
        $projectId = 'lomba-1f6a1'; // ganti sesuai project kamu

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        // Payload pesan
        $message = [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => $title,
                    "body"  => $body,
                ],
                "data" => [
                    "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                    "customKey" => "customValue"
                ]
            ]
        ];

        // Kirim request
        $response = $httpClient->post($url, [
            'json' => $message,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Notification sent',
            'response' => json_decode($response->getBody(), true)
        ]);
    }




    public function cekafkir()
    {





$json = Http::get("https://lomba-1f6a1-default-rtdb.asia-southeast1.firebasedatabase.app/.json")->json();


//  = json_decode($data, true);

foreach ($json['idKandang'] as $id => $ayam) {
    $tanggalMasuk = $ayam['data']['TanggalMasuk'];
    $umurAwal = $ayam['data']['Umur'];

    // hitung selisih hari dari tanggal masuk
    $selisih = Carbon::parse($tanggalMasuk)->diffInDays(Carbon::now());

    // umur total = umurAwal + selisih hari
    $umurTotal = $umurAwal + $selisih;

    if ($umurTotal >= 3) {




$umurTotal=round($umurTotal);


      $request = new \Illuminate\Http\Request([
      'token' =>
      'dQXnbhZlQDy6VJziobJouR:APA91bHIyCeA3L9svpYW7fakw1gBy5Vpv_o9QhULpAQ0nQzI4nefZh9mcJQMPWSpER6DA8AyHOyvnUcSyzX8yyTOjV77GGbbFAEa6i8nifM3MA9Lbf1uaJs',
      'title' => $id ,
      'body' => "Umur ayam dengan ID kandang {$id} sudah {$umurTotal} hari"
      ]);
      (new NotificationController())->sendNotification($request);

        echo "👉 Ayam {$id} sudah umur {$umurTotal} hari (>=180)\n";



        // NotificationController::createAyam("A005");
    } else {
        echo "❌ Ayam {$id} baru umur {$umurTotal} hari\n";
    }
}


    }




















}
