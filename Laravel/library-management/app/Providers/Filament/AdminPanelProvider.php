<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use App\Filament\Widgets\BookCopyStats;
use App\Filament\Widgets\BorrowingStats;
use App\Filament\Widgets\FeeRevenueStats;
use App\Filament\Widgets\PopularGenresChart;
use App\Filament\Widgets\MonthlyBorrowingChart;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;

use App\Filament\Widgets\RecentBorrowings;
use App\Filament\Widgets\OverdueBooks;

use App\Filament\Widgets\MonthlyFineCollectionChart;

use App\Filament\Widgets\MemberCategoryPieChart;


class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Library Management System')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\Filament\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\Filament\Pages'
            )
            ->discoverClusters(
                in: app_path('Filament/Clusters'),
                for: 'App\Filament\Clusters'
            )

            ->pages([
                Dashboard::class,
            ])


            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\Filament\Widgets'
            )
            ->widgets([
                AccountWidget::class,

                // Library Overview
                BookCopyStats::class,

                // Borrowing Overview
                BorrowingStats::class,

                // Financial Overview
                FeeRevenueStats::class,

                // Library Analytics
                PopularGenresChart::class,
                MonthlyBorrowingChart::class,

                RecentBorrowings::class,
                OverdueBooks::class,
                MonthlyFineCollectionChart::class,

                MemberCategoryPieChart::class,

            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
