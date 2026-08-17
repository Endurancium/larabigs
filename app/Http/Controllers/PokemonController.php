<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function project(Request $request)
    {
        $name = strtolower($request->input('name', 'pikachu'));

        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$name}");

        $pokemon = $response->successful() ? $response->json() : null;

        return view('main.project', compact('pokemon', 'name'));
    }
}
