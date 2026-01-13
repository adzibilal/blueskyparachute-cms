<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Today\'s Bookings', Booking::whereDate('created_at', today())->count())
                ->description('New bookings today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),
                
            Stat::make('This Month', Booking::whereMonth('created_at', now()->month)->count())
                ->description('Bookings this month')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),
                
            Stat::make('Pending Bookings', Booking::where('status', BookingStatus::PENDING)->count())
                ->description('Awaiting confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Confirmed', Booking::where('status', BookingStatus::CONFIRMED)->count())
                ->description('Confirmed bookings')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
