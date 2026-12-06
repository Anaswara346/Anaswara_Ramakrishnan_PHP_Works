<?php

namespace App\Filament\Resources\LibraryUsers\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BorrowingsRelationManager extends RelationManager
{
    protected static string $relationship = 'borrowings';

    protected static ?string $title = 'Borrowing History';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('borrowing_id')
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('bookCopy.copy_id')
                    ->label('Copy ID'),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->placeholder('Not returned'),

                TextColumn::make('borrowing_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'BORROWED' => 'warning',
                        'RETURNED' => 'success',
                        'LOST' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('borrowing_id', 'desc');
    }
}