<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function categories()
    {
        return Category::orderBy('id')->get();
    }

    public function monthly(Request $request, ReportService $reports)
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = $request->query('month') ?: $reports->latestMonth();

        return [
            'totals' => $reports->totals($month),
            'budget_vs_actual' => $reports->budgetVsActual($month),
            'insights' => $reports->insights($month),
        ];
    }
}
