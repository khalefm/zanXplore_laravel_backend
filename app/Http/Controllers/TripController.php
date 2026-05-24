<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trips = Trip::all()->map(function ($trip) {
            $trip->image = asset($trip->image);
            return $trip;
        });

        return response()->json($trips);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $trip = Trip::create($request->all());

        $trip->image = asset($trip->image);

        return response()->json($trip, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $trip = Trip::findOrFail($id);

        $trip->image = asset($trip->image);

        return response()->json($trip);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $trip = Trip::findOrFail($id);

        $trip->update($request->all());

        $trip->image = asset($trip->image);

        return response()->json($trip);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Trip::destroy($id);

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}