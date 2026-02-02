<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\Theater;
use Illuminate\Support\Facades\DB;

class HallsController extends Controller
{
    public function index(Request $request)
    {
        $theater_id = $request->theater_id;

        $halls = Hall::when($theater_id, function ($query) use ($theater_id) {
            $query->where('theater_id', $theater_id);
        })->get();

        return view('halls.index', compact('halls', 'theater_id'));
    }

    public function create(Request $request)
    {
        $theater_id = $request->theater_id;

        return view('halls.create', compact('theater_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'theater_id' => 'required|exists:theaters,id',
            'name' => 'required|unique:halls|string|max:255',
            'rows' => 'required|array|min:1',
            'rows.*.seats' => 'required|integer|min:1',
        ]);
        DB::transaction(function () use ($request) {

            $hall = Hall::create([
                'theater_id' => $request->theater_id,
                'name' => $request->name,
            ]);

            /*$row = array($request->rows);*/

            foreach ($request->rows as $rowIndex => $rowValues) {

                $seatCount = $rowValues['seats'];

                for ($seatNumber = 1; $seatNumber <= $seatCount; $seatNumber++) {

                    Seat::create([
                        'hall_id' => $hall->id,
                        'seat_row' => $rowIndex + 1,
                        'seat_number' => $seatNumber,

                        // FOR elke row, FOR elke seat in de row, CREATE seat
                        // $seatCount is de aantal seats van de request. in de seatNumber hardcode je de minimum aantal. voor elke loop
                    ]);
                }
            }
        });
        return redirect()
            ->route('halls.index', ['theater_id' => $request->theater_id])
            ->with('success', 'Hall created successfully');
    }

    public function show(Hall $hall, Request $request)
   {

       $theater = $request->theater_id;

       $seats = Seat::where('hall_id', $hall->id)
           ->orderBy('seat_row')
           ->orderBy('seat_number')
           ->get()
           ->groupBy('seat_row');

       return view('halls.show', compact('hall', 'seats', 'theater'));
   }

   public function edit(Hall $hall, Request $request)
   {
       $rows = Seat::where('hall_id', $hall->id)
           ->select('seat_row', DB::raw('COUNT(*) as seats'))
           ->groupBy('seat_row')
           ->orderBy('seat_row')
           ->get();

       return view('halls.edit', compact('hall', 'rows'));
   }

    public function update(Request $request, Hall $hall)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:halls,name,' . $hall->id,
            'rows' => 'required|array|min:1',
            'rows.*.seats' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $hall) {

            $hall->update([
                'name' => $request->name,
            ]);

            foreach ($request->rows as $rowIndex => $rowData) {

                $rowNumber = $rowIndex + 1;
                $newSeatCount = $rowData['seats'];

                $existingSeatCount = Seat::where('hall_id', $hall->id)
                    ->where('seat_row', $rowNumber)
                    ->count();

                if ($newSeatCount < $existingSeatCount) {

                    Seat::where('hall_id', $hall->id)
                        ->where('seat_row', $rowNumber)
                        ->where('seat_number', '>', $newSeatCount)
                        ->delete();
                }

                if ($newSeatCount > $existingSeatCount) {

                    for ($seatNumber = $existingSeatCount + 1;
                         $seatNumber <= $newSeatCount;
                         $seatNumber++) {

                        Seat::create([
                            'hall_id'     => $hall->id,
                            'seat_row'    => $rowNumber,
                            'seat_number' => $seatNumber,
                        ]);
                    }
                }

            }

            $maxRow = count($request->rows);

            Seat::where('hall_id', $hall->id)
                ->where('seat_row', '>', $maxRow)
                ->delete();
        });

        return redirect()
            ->route('halls.show', $hall)
            ->with('success', 'Hall updated successfully');

    }

    public function destroy(Hall $hall)
    {
        Seat::where('hall_id', $hall->id)->delete();

        $hall->delete();

        return redirect()
            ->route('halls.index', ['theater_id' => $hall->theater_id])
            ->with('success', 'Hall and seats deleted successfully');
    }
}
