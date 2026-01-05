<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $query = Station::with('category')
            ->where('activo', true);

        if ($request->has('popular') && $request->popular == 'true') {
            $query->where('popular', true);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $stations = $query->get()->map(function ($station) {
            return [
                'id' => $station->id,
                'nombre' => $station->nombre,
                'logo' => $station->logo ? asset('storage/' . $station->logo) : null,
                'category' => $station->category ? $station->category->nombre : null,
                'category_id' => $station->category_id,
                'stream_url' => $station->stream_url,
                'popular' => (bool)$station->popular,
                'activo' => (bool)$station->activo,
                'created_at' => $station->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $stations,
            'count' => $stations->count(),
        ]);
    }

    public function popular()
    {
        $stations = Station::with('category')
            ->where('activo', true)
            ->where('popular', true)
            ->get()
            ->map(function ($station) {
                return [
                    'id' => $station->id,
                    'nombre' => $station->nombre,
                    'logo' => $station->logo ? asset('storage/' . $station->logo) : null,
                    'category' => $station->category ? $station->category->nombre : null,
                    'stream_url' => $station->stream_url,
                    'created_at' => $station->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $stations,
            'count' => $stations->count(),
        ]);
    }
}
