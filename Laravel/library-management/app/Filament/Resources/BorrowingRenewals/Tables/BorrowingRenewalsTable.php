<?php

namespace App\Filament\Resources\BorrowingRenewals\Tables;

use App\Models\BorrowingRenewal;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BorrowingRenewalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('renewal_id')
                    ->label('Renewal ID')
                    ->sortable(),

                TextColumn::make('borrowing.libraryUser.user_name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('borrowing.book.title')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('previous_due_date')
                    ->label('Previous Due Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('new_due_date')
                    ->label('New Due Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('renewed_at')
                    ->label('Renewed At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('renewed_at', 'desc');
    }
}
