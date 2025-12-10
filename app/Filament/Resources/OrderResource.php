<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }


public static function table(Table $table): Table
{
    return $table
        // 1. FITUR AUTO REFRESH (Cek data baru tiap 5 detik)
        ->poll('2s') 
        
        ->columns([
            // 2. KOLOM TANGGAL & WAKTU (Format: 06 Dec 2025, 19:30)
            Tables\Columns\TextColumn::make('created_at')
                ->label('Waktu Order')
                ->dateTime('d M Y, H:i') 
                ->sortable(),

            Tables\Columns\TextColumn::make('table_number')
                ->label('Meja')
                ->badge()
                ->color('warning'),

            Tables\Columns\TextColumn::make('customer_name')
                ->label('Pelanggan')
                ->searchable(), // Tambahkan searchable biar gampang cari nama

            Tables\Columns\TextColumn::make('total_price')
                ->money('IDR'),

            Tables\Columns\SelectColumn::make('status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ])
                ->selectablePlaceholder(false),
        ])
        ->defaultSort('created_at', 'desc')
        ->actions([
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
