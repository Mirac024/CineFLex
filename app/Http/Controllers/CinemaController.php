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
        $cinemas = Theater::with('city')->get();

        return view('Cinemas.cinemasDashboard', ['cinemas' => $cinemas]);


    }

    public function showEditCinema($id)
    {
        $cinema = Theater::with('city')->findOrFail($id);
        $cities = City::all();

        return view('cinemas.cinemasEdit', compact('cinema', 'cities'));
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

        $newCinema = Theater::create($data);

        return redirect()->route('Cinemas')->with('success', 'Account succesvol aangemaakt!');

    }


    public function EditCinema(Request $request, $id)
    {
        $cinema = Theater::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'street_name' => 'required|string',
            'house_numbeer' => 'required|numeric',
            'zip_code' => 'required|string',
        ]);

        $cinema->update($data);

        return redirect()->route('Cinemas')->with('success', 'Cinema succesvol bijgewerkt!');
    }



    public function deleteCinema(Request $request, $id)
    {
        $delete = Theater::findOrFail($id);
        $delete->delete();
        return redirect()->route('Cinemas');
    }


}
