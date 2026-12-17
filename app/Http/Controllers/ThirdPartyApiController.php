<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
class ThirdPartyApiController extends Controller
{
    public function index() { $response = Http::timeout(8)->get('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json'); $provinces = $response->successful() ? $response->json() : []; return view('integrasi-api', compact('provinces')); }
    public function regencies(string $provinceId) { $response = Http::timeout(8)->get("https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$provinceId}.json"); if (! $response->successful()) return response()->json(['message'=>'Layanan wilayah sedang tidak tersedia.'],503); return response()->json($response->json()); }
    public function weather() { $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast',['latitude'=>-6.21,'longitude'=>106.85,'current'=>'temperature_2m,wind_speed_10m']); if (! $response->successful()) return response()->json(['message'=>'Data cuaca belum dapat dimuat.'],503); return response()->json($response->json('current')); }
}
