<?php

namespace App\Filament\Resources\Books\Schemas;

use App\Models\Genre;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(200),

            TextInput::make('publication_year')
                ->numeric(),

            TextInput::make('isbn')
                ->maxLength(20),

            TextInput::make('physical_format')
                ->required()
                ->maxLength(50),

            Select::make('genre_id')
                ->label('Genre')
                ->options(Genre::pluck('genre_name', 'genre_id'))
                ->searchable()
                ->preload(),

            Textarea::make('description')
                ->rows(4),

            TextInput::make('price')
                ->numeric()
                ->prefix('₹')
                ->required(),

            TextInput::make('number_of_copies')
                ->label('Number of Copies')
                ->numeric()
                ->integer()
                ->minValue(1)
                ->default(1)
                ->required()
                ->dehydrated(false)
                ->visibleOn('create'),

        ]);
    }
}
