<?php

namespace App\Filament\DeskWidgets;

use App\Models\GradeBookRecord;
use App\Models\GradeBookParty;
use App\Models\GradeBookCash;
use App\Models\GradeBookCrew;
use App\Models\GradeBookSupply;
use App\Models\GradeBookDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Grade Book', (string) GradeBookRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Grade Book', (string) GradeBookParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberandco', (string) GradeBookCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) GradeBookCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Grade Book', (string) GradeBookSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberandco', (string) GradeBookDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}
