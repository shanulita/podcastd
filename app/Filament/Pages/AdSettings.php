<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class AdSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-ad';
    protected static ?string $navigationGroup = 'Configuración';
    protected static ?string $navigationLabel = 'Ajustes de Anuncios';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.ad-settings';
}
