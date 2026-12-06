<?php

namespace App\Filament\Resources\Authors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuthorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('author_id')
                    ->label('Author ID')
                    ->sortable(),

                TextColumn::make('author_name')
                    ->label('Author Name')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('biography')
                    ->label('Biography'),

                TextColumn::make('birth_date')
                    ->label('Birth Date')
                    ->date(),

                TextColumn::make('death_date')
                    ->label('Death Date')
                    ->date(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
