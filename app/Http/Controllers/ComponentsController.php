<?php

namespace App\Http\Controllers;

use App\Models\Components;
use Illuminate\Http\Request;

class ComponentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Components::with('cars')->latest()->get();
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
                'car_id' => 'required|exists:cars,id',
                'part_name' => 'required|unique:components,part_name',
                'mileage_km' => 'required',
                'status' => 'required',
            ]);

            $data = Components::create($validated);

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
    public function show(Components $component)
    {
        //
        $component->load('cars');
        return response()->json([
            'message' => 'success',
            'data' => $component
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Components $components)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Components $component)
    {
        //
        try {
            $validated = $request->validate([
                'car_id' => 'required|exists:cars,id',
                'part_name' => 'required|unique:components,part_name,' . $component->id,
                'mileage_km' => 'required',
                'status' => 'required',
            ]);

            $component->update($validated);

            return response()->json([
                'message' => 'success',
                'data' => $component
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
    public function destroy(Components $component)
    {
        //
        try {
            $component->delete();

            return response()->json([
                'message' => 'success',
                'data' => 'Components deleted successfully!'
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'message' => 'error',
                'data' => $th->getMessage()
            ], 400);
        }
    }
}
