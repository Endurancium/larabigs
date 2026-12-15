<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function project(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:50',
        ]);

        $name = strtolower(trim((string) ($validated['name'] ?? 'pikachu')));
        $name = $name !== '' ? $name : 'pikachu';

        $response = Http::get('https://pokeapi.co/api/v2/pokemon/' . rawurlencode($name));

        $pokemon = $response->successful() ? $response->json() : null;

        return view('main.project', compact('pokemon', 'name'));
    }
}