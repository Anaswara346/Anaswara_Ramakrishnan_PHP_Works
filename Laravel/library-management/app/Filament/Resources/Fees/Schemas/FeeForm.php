<?php

namespace App\Filament\Resources\Fees\Schemas;

use App\Models\Borrowing;
use App\Models\LibraryUser;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')
                ->label('Library Member')
                ->options(
                    LibraryUser::pluck('user_name', 'user_id')
                )
                ->searchable()
                ->required(),

            Select::make('borrowing_id')
                ->label('Borrowing ID')
                ->options(
                    Borrowing::pluck('borrowing_id', 'borrowing_id')
                )
                ->searchable()
                ->required(),

            Select::make('fee_type')
                ->label('Fee Type')
                ->options([
                    'LATE' => 'Late Fee',
                    'LOST' => 'Lost Book Fee',
                ])
                ->required(),

            TextInput::make('amount')
                ->label('Fee Amount')
                ->numeric()
                ->prefix('₹')
                ->minValue(0.01)
                ->required(),

            DatePicker::make('fee_date')
                ->label('Fee Date')
                ->default(today())
                ->required(),

            Select::make('paid')
                ->label('Payment Status')
                ->options([
                    0 => 'Unpaid',
                    1 => 'Paid',
                ])
                ->default(0)
                ->required(),

            DatePicker::make('payment_date')
                ->label('Payment Date')
                ->visible(fn ($get) => (bool) $get('paid'))
                ->nullable(),
        ]);
    }
}
