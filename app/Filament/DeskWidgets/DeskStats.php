<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessControlRecord;
use App\Models\BusinessControlParty;
use App\Models\BusinessControlCash;
use App\Models\BusinessControlCrew;
use App\Models\BusinessControlSupply;
use App\Models\BusinessControlDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Control', (string) BusinessControlRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Control', (string) BusinessControlParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowpoint', (string) BusinessControlCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) BusinessControlCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Control', (string) BusinessControlSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowpoint', (string) BusinessControlDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
