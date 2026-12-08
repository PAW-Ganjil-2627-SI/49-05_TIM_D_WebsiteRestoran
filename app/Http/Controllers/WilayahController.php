<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $provinces = [];

        try {
            $response = Http::timeout(5)->get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
            if ($response->successful()) {
                $provinces = $response->json() ?? [];
            }
        } catch (\Throwable $e) {
            $provinces = [];
        }

        return view('tambah.wilayah', compact('provinces'));
    }
}