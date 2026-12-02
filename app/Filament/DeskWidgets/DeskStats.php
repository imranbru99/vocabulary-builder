<?php

namespace App\Filament\DeskWidgets;

use App\Models\VocabWord;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Words', (string) VocabWord::query()->count())
                ->description('Wordjar records')
                ->color('primary'),
        ];
    }
}
