<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Styles / Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen min-w-screen bg-white font-serif">
        <header class="flex justify-between items-center p-4 bg-teal-100 text-slate-900">
            <h1 class="text-4xl tracking-wider font-semibold">ArtCoco</h1>
            <input class="focus:outline-none text-3xl bg-teal-50 flex-1 mx-16 px-4 py-2" type="text" placeholder="Search for your favorite art..." />
            <div>
                <button class="bg-teal-400 active:bg-teal-500 text-3xl font-semibold text-slate-50 py-2 px-4 mr-2">Login</button>
                <button class="bg-emerald-400 active:bg-emerald-500 text-3xl font-semibold text-slate-50 py-2 px-4">Register</button>
            </div>
        </header>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 p-4">
        {{-- <div class="flex gap-4 p-4"> --}}
        {{-- <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 xl:columns-5 gap-4 p-4 space-y-4"> --}}
            {{-- @foreach ($artworks as $artwork)
            <div class="border-1 border-slate-500 bg-amber-100 h-72 flex flex-col">
                <img src="{{ Storage::url($artwork->image) }}" class=" h-3/5 w-full object-cover"/>
                <div class="flex-1 h-full flex items-center justify-center flex-row">
                    <p class="text-slate-800 text-2xl mr-4 flex flex-col">{{ $artwork->title }}</span></p>
                    <p class="text-slate-800 text-2xl mr-4 flex flex-col"><span class="line-through">${{ $artwork->price }}</span><span>${{ $artwork->price }}</span></p>
                    <button class="p-4 bg-amber-600 text-slate-50 text-lg font-semibold italic active:bg-amber-700">Buy Now!</button>
                </div>
            </div>
            @endforeach --}}
            
            @for ($i = 0; $i < 10; $i++)
            @php $src = $i % 2 ? "https://www.theartstory.org/images20/works/rococo_1.jpg" : "https://images.unsplash.com/photo-1549289524-06cf8837ace5" @endphp
            <div class="">
                <img src="{{ $src }}" class="w-full object-cover" id="{{$i}}"/>
                {{-- <div class="flex-1 h-full flex items-center justify-center flex-row">
                    <p class="text-slate-800 text-2xl mr-4 flex flex-col"><span class="line-through">$50</span><span>$35</span></p>
                    <button class="p-4 bg-amber-600 text-slate-50 text-lg font-semibold italic active:bg-amber-700">Buy Now!</button>
                </div> --}}
            </div>
            @endfor
            {{-- @for ($i = 0; $i < 10; $i++)
            <div class="border-1 border-slate-500 bg-amber-100 h-72 flex flex-col">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class=" h-3/5 w-full object-cover"/>
                <div class="flex-1 h-full flex items-center justify-center flex-row">
                    <p class="text-slate-800 text-2xl mr-4 flex flex-col"><span class="line-through">$50</span><span>$35</span></p>
                    <button class="p-4 bg-amber-600 text-slate-50 text-lg font-semibold italic active:bg-amber-700">Buy Now!</button>
                </div>
            </div>
            @endfor --}}
        </div>
        
    </body>
</html>
