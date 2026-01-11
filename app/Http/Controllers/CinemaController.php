<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Theater;
use App\Models\City;


class CinemaController extends Controller
{
    public function showCreateCinema()
    {
        $cities = City::all();

        return view('cinemas.cinemaCreate', compact('cities'));
    }

    public function showCinemas()
    {
        $theaters = Theater::with('city')->get();

        return view('Cinemas.cinemasDashboard', ['theaters' => $theaters]);
    }

    public function showEditCinema($id)
    {
        $theater = Theater::with('city')->findOrFail($id);
        $cities = City::all();

        return view('cinemas.cinemasEdit', compact('theater', 'cities'));
    }

    public function CreateCinemas(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'street_name' => 'required|string',
            'house_numbeer' => 'required|numeric',
            'zip_code' => 'required|string',
        ]);

        $newTheater = Theater::create($data);

        return redirect()->route('Cinemas')->with('success', 'Account succesvol aangemaakt!');
    }

    public function EditCinema(Request $request, $id)
    {
        $theater = Theater::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'street_name' => 'required|string',
            'house_numbeer' => 'required|numeric',
            'zip_code' => 'required|string',
        ]);

        $theater->update($data);

        return redirect()->route('Cinemas')->with('success', 'Cinema succesvol bijgewerkt!');
    }

    public function deleteCinema(Request $request, $id)
    {
        $delete = Theater::findOrFail($id);
        $delete->delete();
        return redirect()->route('Cinemas');
    }
}
