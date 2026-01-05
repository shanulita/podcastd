<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PodcastResource\Pages;
use App\Models\Podcast;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PodcastResource extends Resource
{
    protected static ?string $model = Podcast::class;
    protected static ?string $navigationIcon = 'heroicon-o-music-note';
    protected static ?string $navigationGroup = 'Contenido';
    protected static ?string $navigationLabel = 'Podcasts';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información del Podcast')
                ->schema([
                    Forms\Components\TextInput::make('titulo')
                        ->label('Título')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('imagen')
                        ->label('Imagen')
                        ->image()
                        ->directory('podcasts')
                        ->preserveFilenames(),
                    Forms\Components\TextInput::make('audio_url')
                        ->label('Audio URL')
                        ->required()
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
            Tables\Columns\TextColumn::make('titulo')->label('Título')->searchable()->sortable(),
            Tables\Columns\IconColumn::make('activo')->label('Activo')->boolean(),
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
            'index' => Pages\ListPodcasts::route('/'),
            'create' => Pages\CreatePodcast::route('/create'),
            'edit' => Pages\EditPodcast::route('/{record}/edit'),
        ];
    }
}
