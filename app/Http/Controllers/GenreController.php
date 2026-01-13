<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $genres = Genre::all();
        return view('Genres.genres_view', compact('genres'));
    }

    public function create()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        return view('Genres.genres_create');
    }

    public function store(Request $request)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'name' => 'required|max:100|unique:Genres,name',
        ]);

        Genre::create([
            'name' => $request->name,
        ]);

        return redirect('/Genres');
    }

    public function edit($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $genre = Genre::findOrFail($id);
        return view('Genres.genres_edit', compact('genre'));
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'name' => 'required|max:100|unique:Genres,name,' . $id,
        ]);

        $genre = Genre::findOrFail($id);
        $genre->update([
            'name' => $request->name,
        ]);

        return redirect('/Genres');
    }

    public function destroy($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $genre = Genre::findOrFail($id);
        $genre->delete();

        return redirect('/Genres');
    }
}
