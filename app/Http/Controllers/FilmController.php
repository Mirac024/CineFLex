<?php
namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\RequestedFilm;
use App\Models\Theater;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Mail\FilmAanvraagGeaccepteerd;
use App\Mail\FilmAanvraagAfgewezen;
use App\Models\OwnedFilm;
use Illuminate\Support\Facades\Mail;



class FilmController extends Controller
{

    public function create()
    {
        $genres = Genre::all();
        return view('Films.films_create', compact('genres'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|max:255|unique:Films,title',
            'genre_id'    => 'required|exists:Genres,id',

            'duration'    => 'required|integer|min:1|max:500',

            'age_rating'  => 'required|integer|min:0|max:21',

            'bio'         => 'nullable',
            'front_cover' => 'nullable|image|max:2048',
        ]);

        $path = null;


        if ($request->hasFile('front_cover')) {


            $path = $request->file('front_cover')->store('Films', 'public');
        }


        Film::create([
            'title'       => $request->title,
            'bio'         => $request->bio,
            'genre_id'    => $request->genre_id,
            'duration'    => $request->duration,
            'age_rating'  => $request->age_rating,
            'front_cover' => $path,
        ]);

        return redirect('/Films');
    }


    public function index()
    {
        $films = Film::with('genre')->get();
        return view('Films.film_view', compact('films'));
    }

    public function showAanvragen()
    {
        $aanvragen = RequestedFilm::with(['film', 'user.theater'])
            ->orderBy('created_at', 'desc')
            ->get();


        return view('films.aanvragen', compact('aanvragen'));
    }

    public function show($id)
    {
        $film = Film::with('genre')->findOrFail($id);
        $theaters = Theater::with('city')->get();
        return view('Films.films_show', compact('film','theaters'));
    }

    public function edit($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/Auth');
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
            'title' => 'required|max:255|unique:Films,title,' . $id,
            'genre_id'    => 'required|exists:Genres,id',

            'duration'    => 'required|integer|min:1|max:500',

            'age_rating'  => 'required|integer|min:0|max:21',

            'bio'         => 'nullable',
            'front_cover' => 'nullable|image|max:2048',
        ]);

        $film = Film::findOrFail($id);

        if ($request->hasFile('front_cover')) {
            $path = $request->file('front_cover')->store('Films', 'public');
            $film->front_cover = $path;
        }

        $film->update([
            'title'      => $request->title,
            'bio'        => $request->bio,
            'genre_id'   => $request->genre_id,
            'duration'  => $request->duration,
            'age_rating'=> $request->age_rating,
        ]);

        return redirect('/Films');
    }
    public function destroy($id)
    {
        $film = Film::findOrFail($id);


        if ($film->front_cover) {
            Storage::disk('public')->delete($film->front_cover);
        }


        $film->delete();

        return redirect('/Films');
    }

    public function aanvraag($film_id)
    {
        $user = \App\Models\User::find(session('user_id'));

        if (!$user || !$user->theater_id) {
            return back()->with('error', 'Je bent niet gekoppeld aan een bioscoop.');
        }


        $exists = \App\Models\RequestedFilm::where('film_id', $film_id)
            ->where('cinema_id', $user->theater_id)
            ->whereNull('approval')
            ->first();

        if ($exists) {
            return back()->with('error', 'Je hebt deze film al aangevraagd.');
        }

        RequestedFilm::create([
            'film_id'     => $film_id,
            'user_id'     => $user->id,
            'cinema_id'   => $user->theater_id,
            'approval'    => null,
        ]);

        return back()->with('success', 'Film aanvraag verzonden!');
    }


    public function accepteren($id)
    {

        $aanvraag = \App\Models\RequestedFilm::with(['film', 'user', 'theater'])->findOrFail($id);
        $aanvraag->approval = 1;
        $aanvraag->save();

        OwnedFilm::create([
            'App\Models\Film' => $aanvraag->film->id,
            'App\Models\Theater' => $aanvraag->theater->id,
            'expiration_date' => now()->addYear(),
        ]);




        try {
            Mail::to($aanvraag->user->email)->send(new FilmAanvraagGeaccepteerd($aanvraag));
        } catch (\Exception $e) {
            \Log::error('Email verzenden mislukt: ' . $e->getMessage());
        }

        return back()->with('success', 'Aanvraag geaccepteerd en email verzonden!');
    }

    public function weigeren($id)
    {
        $aanvraag = \App\Models\RequestedFilm::with(['film', 'user', 'theater'])->findOrFail($id);
        $aanvraag->approval = 0;
        $aanvraag->save();

        // Verstuur email naar manager
        try {
            Mail::to($aanvraag->user->email)->send(new FilmAanvraagAfgewezen($aanvraag));
        } catch (\Exception $e) {

            \Log::error('Email verzenden mislukt: ' . $e->getMessage());
        }

        return back()->with('error', 'Aanvraag geweigerd en email verzonden.');
    }


    public function mijnAanvragen()
    {
        $user_id = session('user_id');
        $aanvragen = \App\Models\RequestedFilm::where('user_id', $user_id)
            ->with(['film', 'theater'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('films.mijn-aanvragen', compact('aanvragen'));
    }



}
