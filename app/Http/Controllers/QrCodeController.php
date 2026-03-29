<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    //
    public function show(){

        $QR_CODE = QrCode::size(200)
        ->color(255, 0, 0) //rouge
        ->backgroundColor(255,255,255)
        ->generate('https://jery-portal.vercel.app/');

        return view('qr_code', compact('QR_CODE'));
    }
}
