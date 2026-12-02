<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesRetailRecord;
use App\Models\UserRolesRetailParty;
use App\Models\UserRolesRetailCash;
use App\Models\UserRolesRetailCrew;
use App\Models\UserRolesRetailSupply;
use App\Models\UserRolesRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Retail', (string) UserRolesRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Retail', (string) UserRolesRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetworks', (string) UserRolesRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) UserRolesRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Retail', (string) UserRolesRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetworks', (string) UserRolesRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
