<?php

use App\Http\Controllers\ArtworkController;
use App\Models\Artwork;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $artworks = Artwork::all();
    return view('welcome', ['artworks' => $artworks]);
});
Route::get('/try', function () {
    $artworks = Artwork::all();
    return view('try', ['artworks' => $artworks]);
});

Route::resource("artwork", ArtworkController::class)->only(['create', 'store']);