<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;

class download extends Controller
{public function firebasePdf()
{
$url = "https://lomba-1f6a1-default-rtdb.asia-southeast1.firebasedatabase.app/idKandang.json";
$data = Http::get($url)->json();

$pdf = Pdf::loadView('telur', ['data' => $data]);
return response($pdf->output(), 200)
->header('Content-Type', 'application/pdf');
}
}
