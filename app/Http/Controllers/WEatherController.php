<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WEatherController extends Controller
{
   
    public function sky(Request $request)
    {     
        // dd(env('APP_NAME'));
        $city = $request->input('city', 'London');
        $apiKey = config('services.openweather.key');

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        $georesponse = Http::get('http://api.openweathermap.org/geo/1.0/direct', [
            'q' => $city,
            'limit' => 4,
            'appid' => $apiKey,
        ]);

        // dd($response->json());

        $weather = $response->json();
         $positions= $georesponse->json();
        return view('main.team', compact('weather','positions' , 'city'));
    }
};
