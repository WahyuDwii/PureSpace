<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentBookingsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(Booking::query()->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('booking_reference')
                    ->label('Kode Booking')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('service.name')
                    ->label('Layanan')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Customer')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('tanggal_booking') // GANTI: start_time -> tanggal_booking
                    ->label('Tanggal')
                    ->date('d M Y') // Format tanggal
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'completed' => 'gray',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->paginated(false) // Nonaktifkan pagination untuk widget
            ->emptyStateHeading('Belum ada booking')
            ->emptyStateDescription('Booking akan muncul di sini setelah customer melakukan pemesanan.')
            ->emptyStateIcon('heroicon-o-calendar');
    }
}