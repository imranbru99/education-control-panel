<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationControlPanelRecord;
use App\Models\EducationControlPanelParty;
use App\Models\EducationControlPanelCash;
use App\Models\EducationControlPanelCrew;
use App\Models\EducationControlPanelSupply;
use App\Models\EducationControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Control Panel', (string) EducationControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Control Panel', (string) EducationControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorroom', (string) EducationControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) EducationControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Control Panel', (string) EducationControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorroom', (string) EducationControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
