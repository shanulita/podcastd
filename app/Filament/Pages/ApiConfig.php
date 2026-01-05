<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ApiConfig extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-code-bracket';
    protected static ?string $navigationGroup = 'Configuración';
    protected static ?string $navigationLabel = 'Configuración API';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.api-config';

    public function getApiEndpoints(): array
    {
        return [
            [
                'endpoint' => '/api/stations',
                'method' => 'GET',
                'description' => 'Obtener todas las estaciones activas',
                'parameters' => '?popular=true (opcional)',
            ],
            [
                'endpoint' => '/api/categories',
                'method' => 'GET',
                'description' => 'Obtener todas las categorías activas',
            ],
            [
                'endpoint' => '/api/podcasts',
                'method' => 'GET',
                'description' => 'Obtener todos los podcasts activos',
            ],
            [
                'endpoint' => '/api/sliders',
                'method' => 'GET',
                'description' => 'Obtener todos los sliders activos',
            ],
            [
                'endpoint' => '/api/settings',
                'method' => 'GET',
                'description' => 'Obtener configuración de la app',
            ],
            [
                'endpoint' => '/api/ads',
                'method' => 'GET',
                'description' => 'Obtener configuración de anuncios',
            ],
        ];
    }
}
