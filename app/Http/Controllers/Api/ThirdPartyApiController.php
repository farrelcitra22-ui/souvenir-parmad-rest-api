<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ThirdPartyApiController extends Controller
{
    public function provinces()
    {
        $response = Http::timeout(8)->get('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json');
        abort_unless($response->successful(), 502, 'Layanan data provinsi sedang tidak tersedia.');
        return response()->json($response->json());
    }

    public function regencies(string $provinceId)
    {
        abort_unless(ctype_digit($provinceId), 422, 'ID provinsi tidak valid.');
        $response = Http::timeout(8)->get("https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$provinceId}.json");
        abort_unless($response->successful(), 502, 'Layanan data kota/kabupaten sedang tidak tersedia.');
        return response()->json($response->json());
    }


    public function weather()
{
    try {
        $response = Http::connectTimeout(10)
            ->timeout(20)
            ->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m',
                'timezone' => 'Asia/Jakarta',
            ]);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Gagal mengambil data cuaca.'
            ], 503);
        }

        return response()->json(
            $response->json('current')
        );

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Koneksi API cuaca bermasalah.',
            'error' => $e->getMessage()
        ], 503);
    }
}
}