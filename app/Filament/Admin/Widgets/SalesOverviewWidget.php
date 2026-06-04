<?php

namespace App\Filament\Admin\Widgets;

use App\Services\AnalyticsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $analyticsService = app(AnalyticsService::class);
        $metrics = $analyticsService->getSalesMetrics();

        return [
            Stat::make(__('admin.total_revenue'), format_price($metrics['total_revenue']))
                ->description($metrics['revenue_growth'] >= 0
                    ? $metrics['revenue_growth'].'٪ رشد'
                    : abs($metrics['revenue_growth']).'٪ کاهش')
                ->descriptionIcon($metrics['revenue_growth'] >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($metrics['revenue_growth'] >= 0 ? 'success' : 'danger')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
            
            Stat::make(__('admin.total_orders'), number_format($metrics['order_count']))
                ->description($metrics['order_growth'] >= 0
                    ? $metrics['order_growth'].'٪ رشد'
                    : abs($metrics['order_growth']).'٪ کاهش')
                ->descriptionIcon($metrics['order_growth'] >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($metrics['order_growth'] >= 0 ? 'success' : 'danger')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
            
            Stat::make(__('admin.average_order_value'), format_price($metrics['avg_order_value']))
                ->description('۳۰ روز گذشته')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
        ];
    }
}
