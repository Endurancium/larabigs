
<x-header_footer>

    <div class="max-w-2xl mx-auto mt-10 p-6 text-center">

        <form action="{{ route('github') }}" method="GET" class="space-y-4 mb-6">
            <input type="text" name="query" placeholder="Search repositories" value="{{ $query }}"
                   class="border rounded px-3 py-2 w-full">
                   <input type="integer" name="page" placeholder="Page number"
                   class="border rounded px-3 py-2 w-full">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Search
            </button>
        </form>

        @forelse($repos as $repo)
            <div class="border-b pb-3 mb-3 text-left">
                <h3 class="font-bold">{{ $repo['full_name'] }}</h3>
                <p class="text-sm text-gray-600">{{ $repo['description'] }}</p>
                <p>⭐ {{ $repo['stargazers_count'] }} stars</p>
            </div>
        @empty
            <p class="text-red-500">No repositories found.</p>
        @endforelse

        <div class="flex justify-center gap-4 mt-6">
            @if($page > 1)
                <a href="{{ route('github', ['query' => $query, 'page' => $page - 1]) }}" 
                   class="bg-gray-200 px-4 py-2 rounded">
                    ← Previous
                </a>
            @endif
        
            <span class="px-4 py-2">Page {{ $page }}</span>
        
            @if(count($repos) === 5)
                <a href="{{ route('github', ['query' => $query, 'page' => $page + 1]) }}" 
                   class="bg-gray-200 px-4 py-2 rounded">
                    Next →
                </a>
            @endif
        </div>

    </div>
</x-header_footer>