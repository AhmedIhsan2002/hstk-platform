<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\User;
use App\Models\Course;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('إجمالي الطلبات', Order::count())
                ->description('كل الطلبات')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),

            Stat::make('المستخدمين', User::count())
                ->description('عدد المستخدمين')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('المبيعات اليوم', Order::whereDate('created_at', Carbon::today())->sum('total'))
                ->description('ريال سعودي')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('الباقات', Course::count())
                ->description('باقة متاحة')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),
        ];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}
