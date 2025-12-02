<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardOverviewWidget;
use App\Filament\Widgets\RecentBookingsWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    
    protected static ?string $navigationLabel = 'Dashboard';
    
    protected static ?string $title = 'Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            DashboardOverviewWidget::class,
            RecentBookingsWidget::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 2;
    }
}