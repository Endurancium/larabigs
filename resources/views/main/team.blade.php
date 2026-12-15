<x-header_footer>

    {{-- <p class="text-center italic font-serif leading-tight tracking-wide text-blue" 
    style="font-size: 7em; text-shadow: 3px 3px 6px rgba(0,0,0,0.4);">

     {{ 'Please condone patience with the product team. The portfolio will be updated within an hour' }}

 </p>  --}}
 <div class="min-h-screen bg-cover bg-center bg-no-repeat flex items-center justify-center" 
 style="background-image: url('{{ asset('images/nasa-rTZW4f02zY8-unsplash.jpg') }}');">
  
   <div class="max-w-md mx-auto p-6 bg-none rounded-lg shadow-2xl text-center " style="box-shadow: 0 25px 125px -12px rgba(0, 0, 0, 1); margin-top:-300px;">

    <form action="{{ route('team') }}" method="GET" class="space-y-4 mb-4">
    <div class="relative ">
        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <input type="text" name="city" placeholder="Enter city" value="{{ $city ?? '' }}"
               class="border rounded px-3 py-2 pl-10 w-full">
    </div>         
        <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">
            Get Weather
        </button>
    </form>

    @if(!empty($weather['main']))
        <h2 class="text-xl font-bold">{{ $weather['name'] ?? '' }}</h2>
        <p class="text-6xl">{{ $weather['main']['temp'] ?? '' }}°C</p>
        <p class="capitalize">{{ $weather['weather'][0]['description'] ?? '' }}</p>

        <div class="space-y-3 max-h-64 overflow-y-auto">
        @foreach($positions ?? [] as $position)
            <div class="border-b pb-2">
                <h3 class="font-bold">{{ $position['name'] ?? '' }}, {{ $position['country'] ?? '' }}</h3>
                @if(isset($position['state']))
                    <p class="text-md text-white-500 text-shadow: 2px 2px 4px rgba(0, 0, 0, 1.5);">{{ $position['state'] }}</p>
                @endif
                <p>Latitude: <em class='text-red-500'>{{ $position['lat'] ?? '' }}</em></p>
                <p>Longitude: <em class='text-red-500'>{{ $position['lon'] ?? '' }}</em></p>
            </div>
        @endforeach
    </div>
    @else
        <p class="text-red-500">City not found or error fetching data.</p>
        <br>
        <p class="text-red-500">No locations found for "{{ $city ?? '' }}".</p>
    @endif

  </div>

 </div>
 
</x-header_footer>