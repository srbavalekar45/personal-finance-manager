<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class ReportService
{
    /** Latest month that has data, as YYYY-MM. */
    public function latestMonth(): string
    {
        $last = Transaction::max('date');

        return $last ? substr($last, 0, 7) : Carbon::now()->format('Y-m');
    }

    public function totals(string $month): array
    {
        $rows = $this->monthQuery($month)->with('category')->get();

        $sum = fn (callable $filter) => round($rows->filter($filter)->sum('amount'), 2);

        $income = $sum(fn ($t) => $t->category->type === 'income');
        $needs = $sum(fn ($t) => $t->category->bucket === 'need');
        $wants = $sum(fn ($t) => $t->category->bucket === 'want');
        $saved = $sum(fn ($t) => $t->category->bucket === 'saving');
        $spending = round($needs + $wants, 2);

        return [
            'month' => $month,
            'income' => $income,
            'needs' => $needs,
            'wants' => $wants,
            'spending' => $spending,
            'invested_or_saved' => $saved,
            'unallocated' => round($income - $spending - $saved, 2),
            // Everything not consumed counts as saved, whether or not it was moved yet.
            'savings_rate' => $income > 0 ? round(($income - $spending) / $income * 100, 1) : 0.0,
        ];
    }

    public function budgetVsActual(string $month): array
    {
        $actuals = $this->monthQuery($month)
            ->selectRaw('category_id, SUM(amount) AS total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $budgets = Budget::where('month', $month)->pluck('amount', 'category_id');

        return Category::where('type', 'expense')->orderBy('id')->get()
            ->map(function (Category $c) use ($actuals, $budgets) {
                $budget = (float) ($budgets[$c->id] ?? 0);
                $actual = round((float) ($actuals[$c->id] ?? 0), 2);

                return [
                    'category_id' => $c->id,
                    'category' => $c->name,
                    'bucket' => $c->bucket,
                    'budget' => $budget,
                    'actual' => $actual,
                    'variance' => round($budget - $actual, 2), // negative = overspent
                    'used_pct' => $budget > 0 ? round($actual / $budget * 100, 1) : null,
                ];
            })->all();
    }

    public function trend(string $month, int $months = 6): array
    {
        $end = Carbon::createFromFormat('Y-m-d', $month.'-01');

        return collect(range($months - 1, 0))
            ->map(fn ($back) => $this->totals($end->copy()->subMonthsNoOverflow($back)->format('Y-m')))
            ->filter(fn ($t) => $t['income'] > 0 || $t['spending'] > 0)
            ->values()->all();
    }

    public function insights(string $month): array
    {
        $totals = $this->totals($month);
        $rows = collect($this->budgetVsActual($month));
        $out = [];

        // Saving transfers above budget are good news, so only needs and wants are flagged.
        foreach ($rows->where('bucket', '!=', 'saving')->where('variance', '<', 0)->sortBy('variance') as $r) {
            $out[] = sprintf('%s is over budget by ₹%s (%s%% used).', $r['category'], number_format(-$r['variance']), $r['used_pct']);
        }

        if ($totals['income'] > 0) {
            $wantPct = round($totals['wants'] / $totals['income'] * 100, 1);
            $out[] = sprintf('Wants are %s%% of income (50/30/20 guide: 30%% or less).', $wantPct);
            $out[] = sprintf('Savings rate is %s%% (50/30/20 guide: 20%% or more).', $totals['savings_rate']);
        }

        if ($totals['unallocated'] > 0) {
            $out[] = sprintf('₹%s is unallocated: move it to the emergency fund.', number_format($totals['unallocated']));
        } elseif ($totals['unallocated'] < 0) {
            $out[] = sprintf('Outflows exceed income by ₹%s this month.', number_format(-$totals['unallocated']));
        }

        return $out;
    }

    private function monthQuery(string $month)
    {
        $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfDay();

        return Transaction::whereDate('date', '>=', $start->toDateString())
            ->whereDate('date', '<=', $start->copy()->endOfMonth()->toDateString());
    }
}
