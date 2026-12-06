<?php

namespace App\Filament\Resources\Genres\Schemas;

use App\Models\Genre;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GenreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('genre_name')
                    ->label('Genre Name')
                    ->required()
                    ->maxLength(100),

                Select::make('parent_genre_id')
                    ->label('Parent Genre')
                    ->options(
                        Genre::whereNull('parent_genre_id')
                            ->pluck('genre_name', 'genre_id')
                    )
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }
}
