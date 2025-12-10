<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    // Mengatur agar widget ini auto-refresh setiap 5 detik (Realtime)
    protected static ?string $pollingInterval = '2s';

    protected function getStats(): array
    {
        // 1. HITUNG PENDAPATAN HARI INI
        // Hanya hitung yang statusnya 'paid' (sudah bayar) atau 'completed' (selesai)
        $incomeToday = Order::whereDate('created_at', Carbon::today())
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_price');

        // 2. HITUNG PRODUK TERJUAL HARI INI
        // Kita harus join ke tabel order_items dan filter berdasarkan status order induknya
        $productsSoldToday = OrderItem::whereHas('order', function ($query) {
            $query->whereDate('created_at', Carbon::today())
                  ->whereIn('status', ['paid', 'completed']);
        })->sum('quantity');

        // 3. HITUNG PENDAPATAN BULAN INI (Opsional, agar admin senang lihat angka besar)
        $incomeMonth = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_price');

        return [
            // KARTU 1: PENDAPATAN HARI INI
            Stat::make('Pendapatan Hari Ini', 'Rp ' . number_format($incomeToday, 0, ',', '.'))
                ->description('Uang masuk hari ini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success') // Warna Hijau
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Grafik hiasan (dummy)

            // KARTU 2: PRODUK TERJUAL HARI INI
            Stat::make('Produk Terjual', $productsSoldToday . ' Item')
                ->description('Total menu keluar hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'), // Warna Kuning/Orange

            // KARTU 3: PENDAPATAN BULAN INI
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($incomeMonth, 0, ',', '.'))
                ->description('Akumulasi bulan ' . Carbon::now()->format('F'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'), // Warna Biru
        ];
    }
}