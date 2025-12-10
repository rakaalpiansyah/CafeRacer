<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget; // <-- Perhatikan ini beda
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class ProductSalesStats extends BaseWidget
{
    // Agar tabel lebar penuh
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Penjualan Produk';
    
    // Urutan tampilan (di bawah kartu statistik)
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    // Hitung Terjual Hari Ini
                    ->withSum(['orderItems as sold_today' => function (Builder $query) {
                        $query->whereHas('order', function ($q) {
                            $q->whereDate('created_at', Carbon::today())
                              ->whereIn('status', ['paid', 'completed']);
                        });
                    }], 'quantity')

                    // Hitung Terjual Bulan Ini
                    ->withSum(['orderItems as sold_month' => function (Builder $query) {
                        $query->whereHas('order', function ($q) {
                            $q->whereMonth('created_at', Carbon::now()->month)
                              ->whereIn('status', ['paid', 'completed']);
                        });
                    }], 'quantity')
                    
                    // Urutkan dari yang paling laku hari ini
                    ->orderByDesc('sold_today')
            )
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Foto'),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Menu')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('sold_today')
                    ->label('Terjual Hari Ini')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->formatStateUsing(fn ($state) => $state ?? 0),

                Tables\Columns\TextColumn::make('sold_month')
                    ->label('Terjual Bulan Ini')
                    ->badge()
                    ->color('primary')
                    ->alignCenter()
                    ->formatStateUsing(fn ($state) => $state ?? 0),
            ]);
    }
}