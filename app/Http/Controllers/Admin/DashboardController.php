<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CustomRequestStatus;
use App\Enums\MessageStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\CustomRequest;
use App\Models\Order;
use App\Services\Statistics;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Statistics $statistics): View
    {
        $today = CarbonImmutable::today();
        $period = $request->string('period')->toString() === 'year' ? 'year' : 'month';
        $series = $period === 'year' ? $statistics->yearlyVisits(6) : $statistics->monthlyVisits(6);

        $monthStart = $today->startOfMonth();
        $weekClicks = $statistics->whatsappClicks($today->subDays(6), $today);
        $previousWeekClicks = $statistics->whatsappClicks($today->subDays(13), $today->subDays(7));
        $lastPoint = $series->last()['visits'] ?? 0;
        $previousPoint = $series->slice(-2, 1)->first()['visits'] ?? 0;

        return view('admin.dashboard', [
            'period' => $period,
            'series' => $series,
            'seriesChange' => Statistics::change($lastPoint, $previousPoint),
            'openOrders' => Order::query()->open()->count(),
            'newOrdersThisWeek' => Order::query()->where('created_at', '>=', $today->subDays(6))->count(),
            'ordersInProgress' => Order::query()->where('status', OrderStatus::InProgress)->count(),
            'weekClicks' => $weekClicks,
            'weekClicksChange' => Statistics::change($weekClicks, $previousWeekClicks),
            'monthVisitors' => $statistics->uniqueVisitors($monthStart, $today),
            'dailyVisitors' => $statistics->dailyVisits($today->subDays(29), $today)->pluck('visitors'),
            'openRequests' => CustomRequest::query()->whereIn('status', [CustomRequestStatus::New, CustomRequestStatus::InDiscussion])->count(),
            'newRequestsThisWeek' => CustomRequest::query()->where('created_at', '>=', $today->subDays(6))->count(),
            'unreadMessages' => ContactMessage::query()->where('status', MessageStatus::Unread)->count(),
            'latestUnread' => ContactMessage::query()->where('status', MessageStatus::Unread)->latest()->limit(4)->get(['id', 'name']),
            'latestOrders' => Order::query()->with(['customer', 'product'])->latest()->limit(6)->get(),
            'topProducts' => $statistics->topProducts($today->subDays(29), $today, 4),
        ]);
    }
}
