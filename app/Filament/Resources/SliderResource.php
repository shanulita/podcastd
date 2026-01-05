<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;
    protected static ?string $navigationIcon = 'heroicon-o-collection';
    protected static ?string $navigationGroup = 'Contenido';
    protected static ?string $navigationLabel = 'Sliders';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información del Slider')
                ->schema([
                    Forms\Components\FileUpload::make('imagen')
                        ->label('Imagen')
                        ->image()
                        ->directory('sliders')
                        ->preserveFilenames(),
                    Forms\Components\TextInput::make('link')
                        ->label('Link')
                        ->maxLength(1024),
                    Forms\Components\Toggle::make('activo')
                        ->label('Activo')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('imagen')->label('Imagen')->circular(),
            Tables\Columns\TextColumn::make('link')->label('Link')->limit(50),
            Tables\Columns\IconColumn::make('activo')->label('Activo')->boolean(),
            Tables\Columns\TextColumn::make('created_at')->label('Creado')->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
