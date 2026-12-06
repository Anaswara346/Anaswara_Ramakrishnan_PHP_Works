<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\BookCopy;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookCopyStats extends StatsOverviewWidget
{

    protected ?string $heading = 'Library Overview';

    protected ?string $description = 'Books and physical copy availability';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Books', Book::count())
                ->description('Total book titles in the library')
                ->icon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('Total Copies', BookCopy::count())
                ->description('Total physical book copies')
                ->icon('heroicon-o-rectangle-stack'),

            Stat::make(
                'Available Copies',
                BookCopy::where('copy_status', 'AVAILABLE')->count()
            )
                ->description('Copies available for borrowing')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make(
                'Borrowed Copies',
                BookCopy::where('copy_status', 'BORROWED')->count()
            )
                ->description('Currently borrowed copies')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('warning'),

            Stat::make(
                'Lost Copies',
                BookCopy::where('copy_status', 'LOST')->count()
            )
                ->description('Copies marked as lost')
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),
        ];
    }
}
