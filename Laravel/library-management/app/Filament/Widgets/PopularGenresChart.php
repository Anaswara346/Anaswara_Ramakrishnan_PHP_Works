<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\BookCopy;

class PopularGenresChart extends ChartWidget
{

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Popular Genres Chart';

    protected function getData(): array
    {
        $genres = BookCopy::query()
            ->join('book', 'book_copy.item_id', '=', 'book.item_id')
            ->join('genre', 'book.genre_id', '=', 'genre.genre_id')
            ->select('genre.genre_id', 'genre.genre_name')
            ->selectRaw('COUNT(book_copy.copy_id) as total')
            ->groupBy('genre.genre_id', 'genre.genre_name')
            ->orderBy('genre.genre_name')
            ->get();
        return [
            'labels' => $genres->pluck('genre_name')->toArray(),

            'datasets' => [
                [
                    'label' => 'Copies',
                    'data'  => $genres->pluck('total')->toArray(),

                    'backgroundColor' => [
                        '#285B46',
                        '#668C78',
                        '#C77B61',
                        '#D6A85F',
                        '#7895B2',
                        '#9B86A8',
                        '#B7A99A',
                        '#8C9A82',
                    ],

                    'borderColor' => '#FFFFFF',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
