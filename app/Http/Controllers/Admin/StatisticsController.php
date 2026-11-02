<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Statistics;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    private const PERIODS = [7 => '7 jours', 30 => '30 jours', 90 => '90 jours', 365 => '12 mois'];

    public function __invoke(Request $request, Statistics $statistics): View
    {
        $days = array_key_exists($request->integer('days'), self::PERIODS) ? $request->integer('days') : 30;
        $to = CarbonImmutable::today();
        $from = $to->subDays($days - 1);
        $previousTo = $from->subDay();
        $previousFrom = $previousTo->subDays($days - 1);

        $visits = $statistics->visits($from, $to);
        $visitors = $statistics->uniqueVisitors($from, $to);
        $clicks = $statistics->whatsappClicks($from, $to);
        $orders = Order::query()->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->count();

        return view('admin.statistics', [
            'periods' => self::PERIODS,
            'days' => $days,
            'kpis' => [
                ['label' => 'Visites', 'value' => $visits, 'change' => Statistics::change($visits, $statistics->visits($previousFrom, $previousTo))],
                ['label' => 'Visiteurs uniques', 'value' => $visitors, 'change' => Statistics::change($visitors, $statistics->uniqueVisitors($previousFrom, $previousTo))],
                ['label' => 'Clics WhatsApp', 'value' => $clicks, 'change' => Statistics::change($clicks, $statistics->whatsappClicks($previousFrom, $previousTo))],
                ['label' => 'Commandes', 'value' => $orders, 'change' => Statistics::change($orders, Order::query()->whereBetween('created_at', [$previousFrom->startOfDay(), $previousTo->endOfDay()])->count())],
            ],
            'daily' => $days <= 90 ? $statistics->dailyVisits($from, $to) : $statistics->monthlyVisits(12)->map(fn (array $row): array => [...$row, 'visitors' => $row['visits']]),
            'topPages' => $statistics->topBy('path', $from, $to, 8),
            'referrers' => $statistics->topBy('referrer_host', $from, $to),
            'devices' => $statistics->topBy('device', $from, $to, 3),
            'countries' => $statistics->topBy('country', $from, $to),
            'topProducts' => $statistics->topProducts($from, $to, 8),
            'ordersByStatus' => collect(OrderStatus::cases())->map(fn (OrderStatus $status): array => [
                'status' => $status,
                'total' => Order::query()->where('status', $status)->count(),
            ]),
        ]);
    }
}
