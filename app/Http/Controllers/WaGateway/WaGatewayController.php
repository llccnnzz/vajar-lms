<?php

namespace App\Http\Controllers\WaGateway;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class WaGatewayController extends Controller
{
    public function index()
    {
        $waDevice = Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/device');

        $data = [
            'title' => getMenuLabel('wa-gateway'),
            'mods' => 'wa_gateway',
            'waDevice' => $waDevice->json(),
        ];

        return view($this->defaultLayout('wa_gateway.index'), $data);
    }
}
