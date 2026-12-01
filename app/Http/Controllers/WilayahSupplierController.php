<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahSupplierController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');

        $json = $response->json();

        $daftarProvinsi = $json ?? [];
        $total = count($daftarProvinsi);

        return view('wilayah-supplier', compact('total', 'daftarProvinsi'));
    }
}