<?php

namespace App\Http\Controllers;

use App\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::all();
        return view('favorites.index', compact('favorites'));
    }

    public function store(Request $request)
    {
        Favorite::create($request->all());
        return redirect()->route('favorites.index');
    }

    public function destroy($id)
    {
        Favorite::find($id)->delete();
        return redirect()->route('favorites.index');
    }
}