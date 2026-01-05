<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        $podcasts = Podcast::where('activo', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($podcast) {
                return [
                    'id' => $podcast->id,
                    'titulo' => $podcast->titulo,
                    'imagen' => $podcast->imagen ? asset('storage/' . $podcast->imagen) : null,
                    'audio_url' => $podcast->audio_url,
                    'activo' => (bool)$podcast->activo,
                    'created_at' => $podcast->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $podcasts,
            'count' => $podcasts->count(),
        ]);
    }
}
