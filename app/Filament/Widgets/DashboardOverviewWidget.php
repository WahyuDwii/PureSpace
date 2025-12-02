<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $pendingCount = Booking::where('status', 'pending')->count();
        $confirmedCount = Booking::where('status', 'confirmed')->count();
        
        // PERBAIKAN: Gunakan status 'confirmed' untuk menghitung pendapatan
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_amount');

        return [
            Stat::make('Total Layanan', Service::count())
                ->description('Semua layanan')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
                
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Dari booking confirmed')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Total Booking', Booking::count())
                ->description('Semua booking')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
                
            Stat::make('Pending', $pendingCount)
                ->description('Menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Confirmed', $confirmedCount)
                ->description('Terkonfirmasi')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}