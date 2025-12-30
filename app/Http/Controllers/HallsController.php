<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hall;
use App\Models\Seat;

class HallsController extends Controller
{
    public function index()
    {
        return view('halls.index');
    }

   public function create()
   {
       return view('halls.create');
   }

   public function store()
   {
       dd(request()->all());

       request()->validate([
           'name' => 'required|string|max:255',
           'rows' => 'required|array|min:1',
           'rows.*.seats' => 'required|integer|min:1',
       ]);


   }

   public function show($id)
   {

   }

   public function edit($id)
   {

   }

   public function update($id)
   {

   }

   public function destroy($id)
   {

   }
}
