<?php

namespace App\Filament\Widgets;

use App\Models\Fee;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlyFineCollectionChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Fine Collection';

    protected static ?int $sort = 10;

    protected function getData(): array
    {
        // Monthly late fees collected
        $lateFees = Fee::query()
            ->selectRaw('MONTH(payment_date) as month, SUM(amount) as total')
            ->where('paid', 1)
            ->where('fee_type', 'LATE')
            ->whereNotNull('payment_date')
            ->whereYear('payment_date', now()->year)
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->pluck('total', 'month');

        // Monthly lost-book fees collected
        $lostFees = Fee::query()
            ->selectRaw('MONTH(payment_date) as month, SUM(amount) as total')
            ->where('paid', 1)
            ->where('fee_type', 'LOST')
            ->whereNotNull('payment_date')
            ->whereYear('payment_date', now()->year)
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->pluck('total', 'month');

        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'May', 'Jun', 'Jul', 'Aug',
            'Sep', 'Oct', 'Nov', 'Dec',
        ];

        $lateData = [];
        $lostData = [];

        for ($month = 1; $month <= 12; $month++) {
            $lateData[] = (float) ($lateFees[$month] ?? 0);
            $lostData[] = (float) ($lostFees[$month] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Late Fees Collected',
                    'data' => $lateData,
                    'backgroundColor' => '#285B46',
                    'borderColor' => '#285B46',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'Lost Book Fees Collected',
                    'data' => $lostData,
                    'backgroundColor' => '#C77B61',
                    'borderColor' => '#C77B61',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Amount (₹)',
                    ],
                ],
            ],
        ];
    }
}