<?php

namespace App\Filament\Restaurant\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;

class StatsOverview extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()->can('widget_StatsOverview');
    }

    // Polling interval to refresh stats
    protected static ?string $pollingInterval = '15s';
    
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Global Scope 'tenant' handles filtering automatically
        
        // Revenue (All Time) - Dikuangi Refund
        $totalRevenue = Order::whereIn('payment_status', ['paid', 'partial'])
            ->selectRaw('SUM(total_amount - refunded_amount) as net_total')
            ->value('net_total') ?? 0;
        
        // Sales Today - Dikurangi Refund
        $salesToday = Order::whereIn('payment_status', ['paid', 'partial'])
            ->whereDate('created_at', now()->today())
            ->selectRaw('SUM(total_amount - refunded_amount) as net_today')
            ->value('net_today') ?? 0;

        // Order Counts
        $totalOrders = Order::count();
        $paidOrdersCount = Order::whereIn('payment_status', ['paid', 'partial'])->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        
        // Average Order Value (Berdasarkan Net Revenue)
        $aov = $paidOrdersCount > 0 ? $totalRevenue / $paidOrdersCount : 0;

        return [
            Stat::make('Penjualan Hari Ini', 'Rp ' . number_format($salesToday, 0, ',', '.'))
                ->description('Performa hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Rata-rata Pesanan: Rp ' . number_format($aov, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
                
            Stat::make('Pesanan Pending', $pendingOrders)
                ->description('Perlu diproses')
                ->descriptionIcon('heroicon-m-clock')
                ->chart([$pendingOrders, $pendingOrders > 0 ? $pendingOrders-1 : 0])
                ->color($pendingOrders > 0 ? 'danger' : 'success'),
        ];
    }
}
