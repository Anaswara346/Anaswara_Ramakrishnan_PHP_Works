<?php

namespace App\Filament\Resources\Fees\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

use Filament\Actions\Action;
use App\Models\Fee;
use Illuminate\Support\Facades\DB;


class FeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fee_id')
                    ->label('Fee ID')
                    ->sortable(),

                TextColumn::make('libraryUser.user_name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('borrowing.book.title')
                    ->label('Book')
                    ->sortable(),

                TextColumn::make('fee_type')
                    ->label('Fee Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'LATE' => 'warning',
                        'LOST' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('fee_date')
                    ->label('Fee Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('paid')
                    ->label('Payment Status')
                    ->badge()
                    ->formatStateUsing(fn ($state): string =>
                        $state ? 'Paid' : 'Unpaid'
                    )
                    ->color(fn ($state): string =>
                        $state ? 'success' : 'danger'
                    ),

                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date()
                    ->placeholder('Not paid'),
            ])
            ->filters([
                SelectFilter::make('fee_type')
                    ->label('Fee Type')
                    ->options([
                        'LATE' => 'Late Fee',
                        'LOST' => 'Lost Book Fee',
                    ]),

                SelectFilter::make('paid')
                    ->label('Payment Status')
                    ->options([
                        0 => 'Unpaid',
                        1 => 'Paid',
                    ]),
            ])
            ->recordActions([
                Action::make('markAsPaid')
                    ->label('Mark as Paid')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Confirm Fee Payment')
                    ->modalDescription('Are you sure you want to mark this fee as paid?')
                    ->visible(fn (Fee $record): bool => ! $record->paid)
                    ->action(function (Fee $record): void {
                        DB::transaction(function () use ($record) {
                            $record->update([
                                'paid' => 1,
                                'payment_date' => today()->toDateString(),
                            ]);
                        });
                    }),

                // EditAction::make(),
            ]);
    }
}
