
<x-header_footer>

    <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow text-center">

        <form action="{{ route('pokemon') }}" method="GET" class="space-y-4 mb-4">
            <input type="text" name="name" placeholder="Enter Pokémon name" value="{{ $name }}"
                   class="border rounded px-3 py-2 w-full">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Search
            </button>
        </form>

        @if($pokemon)
           <div class="flex items-center ">
        <div><h2 class="text-xl font-bold capitalize pb-2">{{ $pokemon['name'] ?? '' }}</h2>
            <img src="{{ $pokemon['sprites']['other']['official-artwork']['front_default'] ?? $pokemon['sprites']['other']['dream_world']['front_default'] ?? asset('images/logo.jpeg') }}" alt="{{ $pokemon['name'] ?? '' }}" class="mx-auto w-64 h-64">
        </div >
        <div class='font-bold text-xl'>
            <p>Height: {{ $pokemon['height'] ?? '' }}</p>
            <p>Weight: {{ $pokemon['weight'] ?? '' }}</p>
        </div>
        </div>
        @else
            <p class="text-red-500">Pokémon not found.</p>
        @endif

    </div>

</x-header_footer>