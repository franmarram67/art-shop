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
        {{-- <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 p-4"> --}}
        <div class="[column-count:1] sm:[column-count:2] md:[column-count:3] lg:[column-count:4] xl:[column-count:5] gap-4 p-4 space-y-4">
        {{-- <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 xl:columns-5 gap-4 p-4 space-y-4"> --}}
            <div class="">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class="w-full object-cover" id="0"/>
            </div>
            <div class="">
                <img src="https://www.theartstory.org/images20/works/rococo_1.jpg" class="w-full object-cover" id="1"/>
            </div>
            <div class="">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class="w-full object-cover" id="2"/>
            </div>
            <div class="">
                <img src="https://www.theartstory.org/images20/works/rococo_1.jpg" class="w-full object-cover" id="3"/>
            </div>
            <div class="">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class="w-full object-cover" id="4"/>
            </div>
            <div class="">
                <img src="https://www.theartstory.org/images20/works/rococo_1.jpg" class="w-full object-cover" id="5"/>
            </div>
            <div class="">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class="w-full object-cover" id="6"/>
            </div>
            <div class="">
                <img src="https://www.theartstory.org/images20/works/rococo_1.jpg" class="w-full object-cover" id="7"/>
            </div>
            <div class="">
                <img src="https://images.unsplash.com/photo-1549289524-06cf8837ace5" class="w-full object-cover" id="8"/>
            </div>
            <div class="">
                <img src="https://www.theartstory.org/images20/works/rococo_1.jpg" class="w-full object-cover" id="9"/>
            </div>
        </div>
        
    </body>
</html>
