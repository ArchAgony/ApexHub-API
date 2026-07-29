<?php

namespace App\Http\Controllers;

use App\Models\Races;
use Illuminate\Http\Request;

class RacesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Races::latest()->get();
        return response()->json([
            'message' => 'success',
            'data' => $data
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $validated = $request->validate([
                'circuit_name' => 'required|unique:races,circuit_name',
                'race_date' => 'required',
                'total_laps' => 'required',
            ]);

            $data = Races::create($validated);

            return response()->json([
                'message' => 'success',
                'data' => $data
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Races $race)
    {
        //
        return response()->json([
                'message' => 'success',
                'data' => $race
            ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Races $races)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Races $race)
    {
        //
        try {
            $validated = $request->validate([
                'circuit_name' => 'required|unique:races,circuit_name,' . $race->id,
                'race_date' => 'required',
                'total_laps' => 'required',
            ]);

            $race->update($validated);

            return response()->json([
                'message' => 'success',
                'data' => $race
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Races $race)
    {
        //
        try {
            $race->delete();

            return response()->json([
                'message' => 'success',
                'data' => 'Races deleted successfully!'
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 400);
        }
    }
}
