<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('activo', true)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'nombre' => $category->nombre,
                    'activo' => (bool)$category->activo,
                    'created_at' => $category->created_at,
                    'stations_count' => $category->stations()->where('activo', true)->count(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $categories,
            'count' => $categories->count(),
        ]);
    }
}
