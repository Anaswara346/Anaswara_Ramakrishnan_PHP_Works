<?php

namespace App\Filament\Clusters\Fees;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class FeesCluster extends Cluster
{

    protected static ?string $navigationLabel = 'Fees';

    protected static ?int $navigationSort = 6;

     protected static string|\BackedEnum|null $navigationIcon =
        \Filament\Support\Icons\Heroicon::OutlinedWallet;
}
