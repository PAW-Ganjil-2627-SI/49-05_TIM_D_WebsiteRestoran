<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
{
    $response = Http::withoutVerifying()->get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');

    $json = $response->json();

    $provinces = $json;          

        return view('tambah.wilayah', compact('provinces'));
}

}
