<?php
namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
        public function create()
        {
            $genres = Genre::all();
            return view('films_create', compact('genres'));
        }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|max:255|unique:films,title',
            'genre_id'    => 'required|exists:genres,id',

            'duration'    => 'required|integer|min:1|max:500',

            'age_rating'  => 'required|integer|min:0|max:21',

            'bio'         => 'nullable',
            'front_cover' => 'nullable|image|max:2048',
        ]);

        $path = null;


        if ($request->hasFile('front_cover')) {


            $path = $request->file('front_cover')->store('films', 'public');
        }


        Film::create([
            'title'       => $request->title,
            'bio'         => $request->bio,
            'genre_id'    => $request->genre_id,
            'duration'    => $request->duration,
            'age_rating'  => $request->age_rating,
            'front_cover' => $path,
        ]);

        return redirect('/films');
    }


        public function index()
    {
        $films = Film::with('genre')->get();
        return view('film_view', compact('films'));
    }

    public function show($id)
    {
        $film = Film::with('genre')->findOrFail($id);
        return view('films_show', compact('film'));
    }

    public function edit($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }
        $film = Film::findOrFail($id);
        $genres = Genre::all();

        return view('films_edit', compact('film', 'genres'));
    }
    public function update(Request $request, $id)
    {

        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'title' => 'required|max:255|unique:films,title,' . $id,
            'genre_id'    => 'required|exists:genres,id',

            'duration'    => 'required|integer|min:1|max:500',

            'age_rating'  => 'required|integer|min:0|max:21',

            'bio'         => 'nullable',
            'front_cover' => 'nullable|image|max:2048',
        ]);

        $film = Film::findOrFail($id);

        if ($request->hasFile('front_cover')) {
            $path = $request->file('front_cover')->store('films', 'public');
            $film->front_cover = $path;
        }

        $film->update([
            'title'      => $request->title,
            'bio'        => $request->bio,
            'genre_id'   => $request->genre_id,
            'duration'  => $request->duration,
            'age_rating'=> $request->age_rating,
        ]);

        return redirect('/films');
    }
    public function destroy($id)
    {
        $film = Film::findOrFail($id);


        if ($film->front_cover) {
            Storage::disk('public')->delete($film->front_cover);
        }


        $film->delete();

        return redirect('/films');
    }
}
