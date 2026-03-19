<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Geocalizacion;
use Illuminate\Http\Request;

class GeocalizacionController extends Controller
{
    public function index()
    {
        $geolocations = Geocalizacion::orderByDesc('id')->paginate(20);

        return response()->json($geolocations);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'recorded_at' => 'nullable|date',
        ]);

        $geolocation = Geocalizacion::create($validated);

        return response()->json($geolocation, 201);
    }

    public function show(Geocalizacion $geolocation)
    {
        return response()->json($geolocation);
    }

    public function update(Request $request, Geocalizacion $geolocation)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'recorded_at' => 'nullable|date',
        ]);

        $geolocation->update($validated);

        return response()->json($geolocation);
    }

    public function destroy(Geocalizacion $geolocation)
    {
        $geolocation->delete();

        return response()->json(['message' => 'Ubicacion eliminada correctamente.']);
    }
}
