<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CuacaMejaController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005',
        ]);

        $json = $response->json();

        $desa = $json['lokasi']['desa'] ?? '-';
        $kecamatan = $json['lokasi']['kecamatan'] ?? '-';
        $kotkab = $json['lokasi']['kotkab'] ?? '-';
        $lokasi = "$desa, Kec. $kecamatan, $kotkab";
        $daftarCuaca = $json['data'][0]['cuaca'][0] ?? [];

        return view('meja.cuaca', compact('lokasi', 'daftarCuaca'));
    }
}