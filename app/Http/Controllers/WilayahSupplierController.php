<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahSupplierController extends Controller
{
    public function index()
    {
        $daftarProvinsi = [];

        try {
            $response = Http::timeout(5)->get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
            if ($response->successful()) {
                $daftarProvinsi = $response->json() ?? [];
            }
        } catch (\Throwable $e) {
            $daftarProvinsi = [];
        }

        $total = count($daftarProvinsi);

        return view('wilayah-supplier', compact('total', 'daftarProvinsi'));
    }
}