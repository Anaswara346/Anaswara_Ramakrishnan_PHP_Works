<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentBorrowings extends TableWidget
{
    protected static ?string $heading = 'Recent Borrowings';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Borrowing::query()
                    ->with(['libraryUser', 'book'])
                    ->orderByDesc('borrowing_id')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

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
                    ->date('d M Y'),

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
            ->defaultSort('borrowing_id', 'desc')
            ->paginated(false);
    }
}
