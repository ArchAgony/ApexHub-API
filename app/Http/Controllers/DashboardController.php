<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Components;
use App\Models\Races;
use App\Models\Results;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_cars' => Cars::count(),
                'total_components' => Components::count(),
                'total_races' => Races::count(),
                'total_results' => Results::count(),
            ]
        ], 200);
    }
}
