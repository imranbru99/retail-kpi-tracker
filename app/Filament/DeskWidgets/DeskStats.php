<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailKpiTrackerRecord;
use App\Models\RetailKpiTrackerParty;
use App\Models\RetailKpiTrackerCash;
use App\Models\RetailKpiTrackerCrew;
use App\Models\RetailKpiTrackerSupply;
use App\Models\RetailKpiTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail KPI Tracker', (string) RetailKpiTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail KPI Tracker', (string) RetailKpiTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Primeworks', (string) RetailKpiTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) RetailKpiTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail KPI Tracker', (string) RetailKpiTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Primeworks', (string) RetailKpiTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
