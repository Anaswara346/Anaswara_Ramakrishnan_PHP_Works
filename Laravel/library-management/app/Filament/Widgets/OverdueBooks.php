<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class OverdueBooks extends TableWidget
{
    protected static ?string $heading = 'Overdue Books';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Borrowing::query()
                    ->with(['libraryUser', 'book'])
                    ->where('borrowing_status', 'BORROWED')
                    ->whereDate('due_date', '<', today())
                    ->orderBy('due_date')
            )
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID'),

                TextColumn::make('libraryUser.user_name')
                    ->label('Member')
                    ->searchable(),

                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable(),

                TextColumn::make('copy_id')
                    ->label('Copy ID'),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date('d M Y'),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y')
                    ->color('danger'),

                TextColumn::make('days_overdue')
                    ->label('Days Overdue')
                    ->state(fn (Borrowing $record): int =>
                        (int) \Carbon\Carbon::parse($record->due_date)
                            ->startOfDay()
                            ->diffInDays(today()->startOfDay())
                    )
                    ->suffix(' days')
                    ->color('danger'),
            ])
            ->defaultSort('due_date', 'asc')
            ->paginated(false);
    }
}