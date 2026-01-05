<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Artist;
use App\Models\Station;
use App\Models\Podcast;
use App\Models\Slider;
use App\Models\AppSetting;
use App\Models\AdSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario admin
        User::firstOrCreate(
            ['email' => 'admin@podcastde.net'],
            ['name' => 'Admin', 'password' => Hash::make('password123')]
        );

        // Configuración
        AppSetting::firstOrCreate([], [
            'app_titulo' => 'Podcast App',
            'color_primario' => '#3B82F6',
            'descripcion' => 'La mejor app de podcasts y radios en vivo',
        ]);

        AdSetting::firstOrCreate([], [
            'tipo_anuncio' => 'none',
            'interstitial_interval' => 3,
        ]);

        // Categorías de ejemplo
        $categories = [
            ['nombre' => 'Música'],
            ['nombre' => 'Noticias'],
            ['nombre' => 'Deportes'],
            ['nombre' => 'Entretenimiento'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['nombre' => $category['nombre']], $category);
        }

        // Artistas de ejemplo
        $artists = [
            ['nombre' => 'Artista 1', 'imagen' => null],
            ['nombre' => 'Artista 2', 'imagen' => null],
        ];

        foreach ($artists as $artist) {
            Artist::firstOrCreate(['nombre' => $artist['nombre']], $artist);
        }

        // Sliders de ejemplo
        Slider::firstOrCreate([
            'imagen' => 'sliders/sample1.jpg',
        ], [
            'link' => 'https://ejemplo.com',
            'activo' => true,
        ]);
    }
}

