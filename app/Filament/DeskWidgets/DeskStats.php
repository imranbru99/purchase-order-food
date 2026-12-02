<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderFoodRecord;
use App\Models\PurchaseOrderFoodParty;
use App\Models\PurchaseOrderFoodCash;
use App\Models\PurchaseOrderFoodCrew;
use App\Models\PurchaseOrderFoodSupply;
use App\Models\PurchaseOrderFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Food', (string) PurchaseOrderFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Food', (string) PurchaseOrderFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperdesk', (string) PurchaseOrderFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) PurchaseOrderFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Food', (string) PurchaseOrderFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperdesk', (string) PurchaseOrderFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
