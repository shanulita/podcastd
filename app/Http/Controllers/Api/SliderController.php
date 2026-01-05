<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index(Request $request)
    {
        $sliders = Slider::where('activo', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($slider) {
                return [
                    'id' => $slider->id,
                    'imagen' => $slider->imagen ? asset('storage/' . $slider->imagen) : null,
                    'link' => $slider->link,
                    'activo' => (bool)$slider->activo,
                    'created_at' => $slider->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $sliders,
            'count' => $sliders->count(),
        ]);
    }
}
