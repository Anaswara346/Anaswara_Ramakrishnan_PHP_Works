<?php

namespace App\Filament\Resources\Genres\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GenresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('genre_id')
                    ->label('Genre ID')
                    ->sortable(),

                TextColumn::make('genre_name')
                    ->label('Genre Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('parent.genre_name')
                    ->label('Parent Genre')
                    ->placeholder('Main Genre'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
