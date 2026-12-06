<?php

namespace App\Filament\Widgets;

use App\Models\Fee;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FeeRevenueStats extends StatsOverviewWidget
{

    protected ?string $heading = 'Financial Overview';

    protected ?string $description = 'Collected revenue and pending fee amounts';

    protected function getStats(): array
    {
        // Total paid revenue
        $paidRevenue = Fee::where('paid', 1)->sum('amount');

        // Total unpaid fees
        $unpaidFees = Fee::where('paid', 0)->sum('amount');

        // Paid late fees
        $paidLateFees = Fee::where('fee_type', 'LATE')
            ->where('paid', 1)
            ->sum('amount');

        // Paid lost-book fees
        $paidLostFees = Fee::where('fee_type', 'LOST')
            ->where('paid', 1)
            ->sum('amount');

        // Unpaid late fees
        $unpaidLateFees = Fee::where('fee_type', 'LATE')
            ->where('paid', 0)
            ->sum('amount');

        // Unpaid lost-book fees
        $unpaidLostFees = Fee::where('fee_type', 'LOST')
            ->where('paid', 0)
            ->sum('amount');

        return [
            Stat::make('Paid Revenue', '₹ ' . number_format($paidRevenue, 2))
                ->description('Total amount collected')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Unpaid Fees', '₹ ' . number_format($unpaidFees, 2))
                ->description('Total pending collection')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Late Fees Collected', '₹ ' . number_format($paidLateFees, 2))
                ->description('Paid late fees')
                ->color('success'),

            Stat::make('Lost Book Fees Collected', '₹ ' . number_format($paidLostFees, 2))
                ->description('Paid lost-book fees')
                ->color('success'),

            Stat::make('Unpaid Late Fees', '₹ ' . number_format($unpaidLateFees, 2))
                ->description('Pending late fees')
                ->color('warning'),

            Stat::make('Unpaid Lost Book Fees', '₹ ' . number_format($unpaidLostFees, 2))
                ->description('Pending lost-book fees')
                ->color('warning'),
        ];
    }
}
