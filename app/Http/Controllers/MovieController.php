<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OMDbService;

class MovieController extends Controller
{
    protected $omdb;

    public function __construct(OMDbService $omdb)
    {
        $this->omdb = $omdb;
    }

   public function index(Request $request)
{
    $movies = [];
    $searched = false;
    $error = null;

    $page = $request->get('page', 1);

    if ($request->search) {

        $searched = true;

        if (strlen($request->search) < 3) {
            $error = "Minimal 3 karakter untuk pencarian.";
        } else {

            $response = $this->omdb->search($request->search, $page);

            $movies = $response['Search'] ?? [];

            if (empty($movies) && $page == 1) {
                $error = "Film tidak ditemukan.";
            }
        }

    } else {

        $response = $this->omdb->randomMovies();
        $movies = $response['Search'] ?? [];
    }

    // Jika AJAX → return JSON
    if ($request->ajax()) {
        return response()->json($movies);
    }

    return view('movies.index', compact('movies', 'searched', 'error'));
}
    public function show($id)
{
    $movie = $this->omdb->detail($id);

    return view('movies.show', compact('movie'));
}
public function randomMovies()
{
    $keywords = ['batman', 'avengers', 'spiderman', 'harry', 'star', 'love', 'war', 'king'];
    $randomKeyword = $keywords[array_rand($keywords)];

    return $this->search($randomKeyword);
}
}