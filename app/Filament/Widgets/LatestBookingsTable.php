<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBookingsTable extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()->latest()->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->label('Customer'),
                    
                Tables\Columns\TextColumn::make('service.name')
                    ->searchable()
                    ->label('Service'),
                    
                Tables\Columns\TextColumn::make('booking_date')
                    ->date()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state->getColor()),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->since()
                    ->label('Booked'),
            ])
            ->heading('Latest Bookings');
    }
}
