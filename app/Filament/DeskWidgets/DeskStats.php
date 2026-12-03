<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalPropertyRecord;
use App\Models\ClientPortalPropertyParty;
use App\Models\ClientPortalPropertyCash;
use App\Models\ClientPortalPropertyCrew;
use App\Models\ClientPortalPropertySupply;
use App\Models\ClientPortalPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Property', (string) ClientPortalPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Property', (string) ClientPortalPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Cleartable', (string) ClientPortalPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) ClientPortalPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Property', (string) ClientPortalPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cleartable', (string) ClientPortalPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
