<?php

namespace App\Filament\Widgets;

use App\Models\LibraryUser;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MemberCategoryPieChart extends ChartWidget
{
    protected ?string $heading = 'Member Category Distribution';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $members = LibraryUser::query()
            ->join(
                'user_category',
                'library_user.category_id',
                '=',
                'user_category.category_id'
            )
            ->select(
                'user_category.category_name',
                DB::raw('COUNT(library_user.user_id) as total')
            )
            ->groupBy('user_category.category_name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Members',
                    'data' => $members->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#285B46',
                        '#C77B61',
                        '#8A9A8A',
                        '#D6B878',
                        '#6C8295',
                    ],
                    'borderWidth' => 1,
                ],
            ],

            'labels' => $members->pluck('category_name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}