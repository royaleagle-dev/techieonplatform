<?php
namespace App\Filament\Resources\PageVisitResource\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PageVisitStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $viewsToday = (int) PageVisit::whereDate('visit_date', $today)->sum('visits');
        $viewsYesterday = (int) PageVisit::whereDate('visit_date', $yesterday)->sum('visits');
        $visitorsToday = PageVisit::whereDate('visit_date', $today)->distinct()->count('visitor_id');
        $signedInToday = PageVisit::whereDate('visit_date', $today)->whereNotNull('user_email')->distinct()->count('user_email');

        $topPage = PageVisit::whereDate('visit_date', $today)
            ->selectRaw('route_name, path, SUM(visits) as total')
            ->groupBy('route_name', 'path')
            ->orderByDesc('total')
            ->first();

        return [
            Stat::make('Page views today', number_format($viewsToday))
                ->description('Yesterday: '.number_format($viewsYesterday)),
            Stat::make('Visitors today', number_format($visitorsToday))
                ->description($signedInToday.' signed-in user(s)'),
            Stat::make('Most visited page today', $topPage ? (PageVisit::PAGE_LABELS[$topPage->route_name] ?? $topPage->path) : '—')
                ->description($topPage ? number_format((int) $topPage->total).' views' : 'No visits yet'),
        ];
    }
}
