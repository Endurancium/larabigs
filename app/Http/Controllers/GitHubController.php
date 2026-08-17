<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GitHubController extends Controller
{
    public function github(Request $request)
    {
        $validated= $request->validate([
            'query' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1|max:100',
        ]);
    
        $query = $validated['query'] ?? 'laravel';
        $page = $validated['page'] ?? 1 ;
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.github.token'),
            'Accept' => 'application/vnd.github+json',
        ])->get('https://api.github.com/search/repositories', [
            'q' => $query,
            'sort' => 'stars',
            'order' => 'desc',
             'page' => $page,
             'per_page' => 5,
        ]);

        $results = $response->successful() ? $response->json() : null;
        $repos = $results['items'] ?? [];
        $totalCount = $results['total_count'] ?? 0;
        return view('/main/calender', compact('repos', 'query','page','totalCount'));
    }
}
