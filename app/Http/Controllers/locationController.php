<?php

namespace App\Http\Controllers;
use App\Models\city;

use Illuminate\Http\Request;

class locationController extends Controller
{
   //routes
    public function showLocation(){
        $city = city::all();
        return view('locations.locationDashboard', ['city' => $city]);
    }

    public function ShowEditLocation($id)
    {
        $place = city::findOrFail($id);
        return view('locations.locationEdit', compact('place'));
    }
    public function ShowCreateLocation(){
        return view('locations.locationCreate');
    }


    //create locations function
    public function CreateLocation(Request $request){
        $newcity = $request->validate([
            'name' => 'required|string',
        ]);

        $newcity = city::create($newcity);
        return redirect()->route('locations')->with('success', 'Account succesvol aangemaakt!');

    }

    public function create()
    {
        $cities = City::all(); // or orderBy('name')->get()

        return view('cinemas.cinemaCreate', compact('cities'));
    }

    public function EditLocation(Request $request, $id ){
        $location = city:: findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string',
        ]);
        $location->update($data);
        return redirect()->route('locations')->with('success', 'Account succesvol aangepast!');
    }

    public function DeleteLocation(Request $request, $id)
    {
      $delete = city:: findOrFail($id);
      $delete->delete();
      return redirect()->route('locations')->with('success', 'Account succesvol verwijderd!');
    }
}
