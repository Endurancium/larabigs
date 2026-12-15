<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WEatherController extends Controller
{
    public function sky(Request $request)
    {
        $city = trim((string) $request->input('city', 'London')) ?: 'London';
        $apiKey = config('services.openweather.key');

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        $georesponse = Http::get('https://api.openweathermap.org/geo/1.0/direct', [
            'q' => $city,
            'limit' => 4,
            'appid' => $apiKey,
        ]);

        $weather = $response->successful() ? ($response->json() ?? []) : [];
        $positions = $georesponse->successful() ? ($georesponse->json() ?? []) : [];

        return view('main.team', compact('weather','positions', 'city'));
    }
}