<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Services\ReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, ReportService $reports)
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = $request->query('month') ?: $reports->latestMonth();

        return view('dashboard', [
            'month' => $month,
            'totals' => $reports->totals($month),
            'rows' => $reports->budgetVsActual($month),
            'trend' => $reports->trend($month),
            'insights' => $reports->insights($month),
        ]);
    }

    public function saveBudget(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        Budget::updateOrCreate(
            ['category_id' => $data['category_id'], 'month' => $data['month']],
            ['amount' => $data['amount']]
        );

        return redirect()->route('dashboard', ['month' => $data['month']])->with('status', 'Budget saved.');
    }
}
