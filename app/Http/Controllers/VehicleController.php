<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::included()->filter()->sort()->getOrPaginate();
        return response()->json($vehicles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'plate' => 'required|string|max:50',
            'model' => 'required|string|max:255',
            'type'  => 'required|string|max:255'
        ]);

        $vehicle = Vehicle::create($request->all());
        return response()->json($vehicle);
    }

    public function show($id)
    {
        $vehicle = Vehicle::included()->findOrFail($id);
        return response()->json($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($request->all());
        return response()->json($vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return response()->json($vehicle);
    }
}
