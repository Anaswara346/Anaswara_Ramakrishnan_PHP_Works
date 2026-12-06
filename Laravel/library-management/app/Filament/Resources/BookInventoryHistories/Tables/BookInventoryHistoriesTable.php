<?php

namespace App\Filament\Resources\BookInventoryHistories\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookInventoryHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('history_id')
                    ->label('History ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('copy_id')
                    ->label('Book ID')
                    ->sortable(),

                TextColumn::make('activity_type')
                    ->label('Activity')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'BOOK_ADDED' => 'success',
                        'BORROWED' => 'warning',
                        'RETURNED' => 'success',
                        'MARKED_LOST' => 'danger',
                        'MARKED_DAMAGED' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('description')
                    ->label('Description')
                    ->wrap(),

                TextColumn::make('activity_date')
                    ->label('Activity Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('activity_type')
                    ->label('Activity Type')
                    ->options([
                        'BOOK_ADDED' => 'Book Added',
                        'BORROWED' => 'Borrowed',
                        'RETURNED' => 'Returned',
                        'MARKED_LOST' => 'Marked Lost',
                        'MARKED_DAMAGED' => 'Marked Damaged',
                    ]),
            ])
            ->defaultSort('activity_date', 'desc');
    }
}
