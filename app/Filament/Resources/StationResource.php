<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StationResource\Pages;
use App\Models\Station;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;
    protected static ?string $navigationIcon = 'heroicon-o-sound';
    protected static ?string $navigationGroup = 'Contenido';
    protected static ?string $navigationLabel = 'Estaciones';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información de la Estación')
                ->schema([
                    Forms\Components\TextInput::make('nombre')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo')
                        ->image()
                        ->directory('stations')
                        ->preserveFilenames(),
                    Forms\Components\Select::make('category_id')
                        ->label('Categoría')
                        ->options(Category::all()->pluck('nombre','id')->toArray())
                        ->searchable()
                        ->required(),
                    Forms\Components\TextInput::make('stream_url')
                        ->label('Stream URL')
                        ->required()
                        ->maxLength(1024),
                    Forms\Components\Toggle::make('popular')
                        ->label('Popular')
                        ->default(false),
                    Forms\Components\Toggle::make('activo')
                        ->label('Activo')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('logo')->label('Logo')->circular(),
            Tables\Columns\TextColumn::make('nombre')->label('Nombre')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category.nombre')->label('Categoría')->sortable(),
            Tables\Columns\IconColumn::make('activo')->label('Activo')->boolean(),
            Tables\Columns\IconColumn::make('popular')->label('Popular')->boolean(),
            Tables\Columns\TextColumn::make('created_at')->label('Creado')->dateTime()->sortable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('activo')->label('Estado')->options(['1'=>'Activo','0'=>'Inactivo']),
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
            'index' => Pages\ListStations::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit' => Pages\EditStation::route('/{record}/edit'),
        ];
    }
}
