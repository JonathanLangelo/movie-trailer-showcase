<?php

namespace App\Http\Controllers;

class MovieController extends Controller
{
    private $movies;

    public function __construct()
    {
        // Perbaiki path - gunakan 'Data' bukan 'data'
        $this->movies = require base_path('app/Data/movies.php');
    }

    public function index()
    {
        return view('home', ['movies' => $this->movies]);
    }

    public function show($id)
    {
        $movie = collect($this->movies)->firstWhere('id', $id);
        
        if (!$movie) {
            abort(404);
        }

        return view('movie', [
            'movie' => $movie,
            'movies' => $this->movies 
        ]);
    }

    public function genres()
    {
        $genres = collect($this->movies)->pluck('genre')->unique();

        return view('genres', [
            'genres' => $genres,
            'movies' => $this->movies
        ]);
    }

    public function trending()
    {
        $trending = array_slice(array_reverse($this->movies), 0, 4);
        return view('trending', ['trending' => $trending]);
    }
}