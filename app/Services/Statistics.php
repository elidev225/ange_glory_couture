<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Visit;
use App\Models\WhatsappClick;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates the built-in visit and WhatsApp statistics for the admin.
 */
class Statistics
{
    /**
     * Visits per month for the last `$months` months (oldest first).
     *
     * @return Collection<int, array{label: string, start: CarbonImmutable, visits: int}>
     */
    public function monthlyVisits(int $months = 6): Collection
    {
        $start = CarbonImmutable::now()->startOfMonth()->subMonths($months - 1);

        return collect(range(0, $months - 1))->map(function (int $offset) use ($start): array {
            $from = $start->addMonths($offset);

            return [
                'label' => mb_strtoupper(rtrim($from->locale('fr')->isoFormat('MMM'), '.')),
                'start' => $from,
                'visits' => Visit::query()->whereBetween('created_at', [$from, $from->endOfMonth()])->count(),
            ];
        });
    }

    /**
     * Visits per year for the last `$years` years (oldest first).
     *
     * @return Collection<int, array{label: string, start: CarbonImmutable, visits: int}>
     */
    public function yearlyVisits(int $years = 5): Collection
    {
        $start = CarbonImmutable::now()->startOfYear()->subYears($years - 1);

        return collect(range(0, $years - 1))->map(function (int $offset) use ($start): array {
            $from = $start->addYears($offset);

            return [
                'label' => (string) $from->year,
                'start' => $from,
                'visits' => Visit::query()->whereBetween('created_at', [$from, $from->endOfYear()])->count(),
            ];
        });
    }

    /**
     * Visits per day between two dates (inclusive).
     *
     * @return Collection<int, array{label: string, visits: int, visitors: int}>
     */
    public function dailyVisits(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        $rows = Visit::query()
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->get(['visitor_hash', 'created_at'])
            ->groupBy(fn (Visit $visit): string => $visit->created_at->toDateString());

        $days = (int) $from->diffInDays($to) + 1;

        return collect(range(0, $days - 1))->map(function (int $offset) use ($from, $rows): array {
            $day = $from->addDays($offset);
            $visits = $rows->get($day->toDateString(), collect());

            return [
                'label' => $day->locale('fr')->isoFormat('D MMM'),
                'visits' => $visits->count(),
                'visitors' => $visits->unique('visitor_hash')->count(),
            ];
        });
    }

    public function uniqueVisitors(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return Visit::query()
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->distinct()
            ->count('visitor_hash');
    }

    public function visits(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return Visit::query()->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->count();
    }

    public function whatsappClicks(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return WhatsappClick::query()->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->count();
    }

    /**
     * @return Collection<int, object{label: string, total: int}>
     */
    public function topBy(string $column, CarbonImmutable $from, CarbonImmutable $to, int $limit = 6): Collection
    {
        return Visit::query()
            ->select($column.' as label', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->whereNotNull($column)
            ->groupBy($column)
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    /**
     * Products ranked by page views and WhatsApp clicks over the period.
     *
     * @return Collection<int, Product>
     */
    public function topProducts(CarbonImmutable $from, CarbonImmutable $to, int $limit = 5): Collection
    {
        $range = [$from->startOfDay(), $to->endOfDay()];

        return Product::query()
            ->withCount([
                'whatsappClicks as period_clicks' => fn ($query) => $query->whereBetween('created_at', $range),
                'orders as period_orders' => fn ($query) => $query->whereBetween('created_at', $range),
            ])
            ->addSelect(['period_views' => Visit::query()->selectRaw('count(*)')->whereColumn('visits.product_id', 'products.id')->whereBetween('created_at', $range)])
            ->with('primaryImage')
            ->orderByDesc('period_views')
            ->orderByDesc('period_clicks')
            ->limit($limit)
            ->get();
    }

    /**
     * Percentage change between two values, rounded to one decimal.
     */
    public static function change(int $current, int $previous): ?float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
