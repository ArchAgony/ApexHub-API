<?php

namespace App\Http\Controllers;

use App\Models\Results;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResultsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Results::with('races')->latest()->get();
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
                'race_id' => 'required|exists:races,id',
                'driver_name' => [
                    'required',
                    Rule::unique('results')->where(function ($query) use ($request) {
                        return $query->where('race_id', $request->race_id);
                    }),
                ],
                'finish_position' => 'required|integer|min:1',
            ]);

            $pointMapping = [
                1  => 25,
                2  => 18,
                3  => 15,
                4  => 12,
                5  => 10,
                6  => 8,
                7  => 6,
                8  => 4,
                9  => 2,
                10 => 1,
            ];

            $position = $validated['finish_position'];

            $points = $pointMapping[$position] ?? 0;

            $data = Results::create([
                'race_id' => $request->race_id,
                'driver_name' => $request->driver_name,
                'finish_position' => $position,
                'points_earned' => $points
            ]);

            return response()->json([
                'message' => 'success',
                'data' => $data
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Results $result)
    {
        //
        $result->load('races');
        return response()->json([
            'message' => 'success',
            'data' => $result
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Results $results)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Results $result)
    {
        //        
        try {
            $validated = $request->validate([
                'race_id' => 'required|exists:races,id',
                'driver_name' => [
                    'sometimes',
                    'required',
                    Rule::unique('results')
                        ->where(function ($query) use ($request, $result) {
                            return $query->where('race_id', $request->race_id ?? $result->race_id);
                        })
                        ->ignore($result->id),
                ],
                'finish_position' => 'required|integer|min:1',
            ]);

            $pointMapping = [
                1  => 25,
                2  => 18,
                3  => 15,
                4  => 12,
                5  => 10,
                6  => 8,
                7  => 6,
                8  => 4,
                9  => 2,
                10 => 1,
            ];

            $position = $validated['finish_position'];

            $points = $pointMapping[$position] ?? 0;

            $result->race_id = $request->race_id;
            $result->driver_name = $request->driver_name;
            $result->finish_position = $position;
            $result->points_earned = $points;
            $result->save();

            return response()->json([
                'message' => 'success',
                'data' => $result
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Results $result)
    {
        //
        try {
            $result->delete();

            return response()->json([
                'message' => 'success',
                'data' => 'Results deleted successfully!'
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 200);
        }
    }
}
