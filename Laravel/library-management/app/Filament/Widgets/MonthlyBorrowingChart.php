<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlyBorrowingChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Monthly Borrowing & Return Chart';

    protected function getData(): array
    {
        // Monthly borrowings
        $borrowings = Borrowing::query()
            ->selectRaw('MONTH(borrow_date) as month, COUNT(*) as total')
            ->whereYear('borrow_date', now()->year)
            ->groupBy(DB::raw('MONTH(borrow_date)'))
            ->pluck('total', 'month');

        // Monthly returned books
        $returns = Borrowing::query()
            ->selectRaw('MONTH(return_date) as month, COUNT(*) as total')
            ->whereNotNull('return_date')
            ->whereYear('return_date', now()->year)
            ->groupBy(DB::raw('MONTH(return_date)'))
            ->pluck('total', 'month');

        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'May', 'Jun', 'Jul', 'Aug',
            'Sep', 'Oct', 'Nov', 'Dec',
        ];

        $borrowingData = [];
        $returnData = [];

        for ($month = 1; $month <= 12; $month++) {
            $borrowingData[] = $borrowings[$month] ?? 0;
            $returnData[] = $returns[$month] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Borrowed Books',
                    'data' => $borrowingData,
                    'borderColor' => '#285B46',
                    'backgroundColor' => '#285B46',
                    'pointBorderColor' => '#FFFFFF',
                    'pointHoverBackgroundColor' => '#1C4434',
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'borderWidth' => 2,
                    'fill' => false,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Returned Books',
                    'data' => $returnData,
                    'borderColor' => '#C77B61',
                    'backgroundColor' => '#C77B61',
                    'pointBorderColor' => '#FFFFFF',
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'borderWidth' => 2,
                    'fill' => false,
                    'tension' => 0.3,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}