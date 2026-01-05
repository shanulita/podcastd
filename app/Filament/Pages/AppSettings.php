<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class AppSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationGroup = 'Configuración';
    protected static ?string $navigationLabel = 'Ajustes de la App';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.app-settings';
}
