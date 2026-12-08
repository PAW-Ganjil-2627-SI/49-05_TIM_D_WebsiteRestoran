<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaMejaController extends Controller
{
    public function index()
    {
        $lokasi = '-';
        $daftarCuaca = [];

        try {
            $response = Http::timeout(5)->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                'adm4' => '32.04.12.2005',
            ]);

            if ($response->successful()) {
                $json = $response->json();
                $desa = $json['lokasi']['desa'] ?? '-';
                $kecamatan = $json['lokasi']['kecamatan'] ?? '-';
                $kotkab = $json['lokasi']['kotkab'] ?? '-';
                $lokasi = "$desa, Kec. $kecamatan, $kotkab";
                $daftarCuaca = $json['data'][0]['cuaca'][0] ?? [];
            }
        } catch (\Throwable $e) {
            
        }

        return view('meja.cuaca', compact('lokasi', 'daftarCuaca'));
    }
}