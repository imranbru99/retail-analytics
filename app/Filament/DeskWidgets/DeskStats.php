<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailAnalyticsRecord;
use App\Models\RetailAnalyticsParty;
use App\Models\RetailAnalyticsCash;
use App\Models\RetailAnalyticsCrew;
use App\Models\RetailAnalyticsSupply;
use App\Models\RetailAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Analytics', (string) RetailAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Analytics', (string) RetailAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Metrolane', (string) RetailAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) RetailAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Analytics', (string) RetailAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metrolane', (string) RetailAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
