<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BorrowingStats extends StatsOverviewWidget
{

    protected ?string $heading = 'Borrowing Overview';

    protected ?string $description = 'Borrowing activity and return status';
    
    protected function getStats(): array
    {
        return [
            Stat::make('Total Borrowings', Borrowing::count())
                ->description('All borrowing records')
                ->icon('heroicon-o-book-open'),

            Stat::make('Currently Borrowed',
                Borrowing::where('borrowing_status', 'BORROWED')->count()
            )
                ->description('Books not yet returned')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('warning'),

            Stat::make(
                'Returned Books',
                Borrowing::where('borrowing_status', 'RETURNED')->count()
            )
                ->description('Successfully returned books')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make(
                'Overdue Books',
                Borrowing::where('borrowing_status', 'BORROWED')    
                    ->whereDate('due_date', '<', today())
                    ->count()
            )
                ->description('Borrowed books past their due date')
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),       
        ];
    }
}
