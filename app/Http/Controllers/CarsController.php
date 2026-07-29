<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use Illuminate\Http\Request;

class CarsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Cars::latest()->get();
        return response()->json([
            'status' => 'success',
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
                'model_name' => 'required|unique:cars,model_name',
                'chassis_code' => 'required|unique:cars,chassis_code',
                'engine_status' => 'required',
            ]);

            $data = Cars::create($validated);

            return response()->json([
                'status' => 'success',
                'data' => $data
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'status' => 'error',
                'data' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cars $car)
    {
        //
        return response()->json([
            'status' => 'success',
            'data' => $car
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cars $cars)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cars $car)
    {
        //
        try {
            $validated = $request->validate([
                'model_name' => 'required|unique:cars,model_name,' . $car->id,
                'chassis_code' => 'required|unique:cars,chassis_code,' . $car->id,
                'engine_status' => 'required',
            ]);

            $car->update($validated);

            return response()->json([
                'status' => 'success',
                'data' => $car
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'status' => 'error',
                'data' => $th->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cars $car)
    {
        //
        try {
            $car->delete();

            return response()->json([
                'status' => 'success',
                'data' => 'Car deleted successfully!'
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'status' => 'error',
                'data' => $th->getMessage()
            ]);
        }
    }
}
