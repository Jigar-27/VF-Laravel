<?php

namespace App\Http\Controllers\Varsha;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $role = (int) $request->session()->get('varsha_role');
        $userId = (int) $request->session()->get('varsha_user_id');

        if (! in_array($role, [1, 6])) {
            $modules = config('varsha.modules', []);
            foreach ($modules as $key => $module) {
                if ((int) $module['role'] === $role) {
                    return redirect()->route('varsha.modules.records', ['module' => $key, 'userId' => $userId]);
                }
            }
        }

        $roleCounts = DB::table('user')
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        $modules = config('varsha.modules', []);

        $filters = $request->validate([
            'period' => ['nullable', 'string', 'in:1,2,3,6,12'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $recordCounts = [];
        $financials = [
            'income_pending' => 0,
            'income_paid' => 0,
            'expense_pending' => 0,
            'expense_paid' => 0,
        ];

        // Determine date range
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if (! empty($filters['period'])) {
            $startDate = now()->subMonths((int) $filters['period'])->startOfDay()->toDateString();
            $endDate = now()->endOfDay()->toDateString();
        }

        $sixMonthsAgo = now()->subMonths(5)->startOfMonth()->toDateString();
        $monthlyFinancials = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $monthlyFinancials[$month] = ['income' => 0, 'expense' => 0];
        }

        foreach ($modules as $key => $module) {
            $recordCounts[$key] = DB::table($module['record_table'])->count();

            // Financial Summary
            $amountField = ($key === 'employee') ? 'salary' : 'price';

            // Base queries for this module
            $pendingQuery = DB::table($module['record_table'])->where('status', '!=', 'Paid');
            $paidQuery = DB::table($module['record_table'])->where('status', '=', 'Paid');

            $recentPaid = DB::table($module['record_table'])
                ->where('status', '=', 'Paid')
                ->where('date', '>=', $sixMonthsAgo)
                ->get(['date', $amountField]);

            foreach ($recentPaid as $rec) {
                if (! $rec->date) {
                    continue;
                }
                $month = date('Y-m', strtotime($rec->date));
                if (isset($monthlyFinancials[$month])) {
                    if ($key === 'customer') {
                        $monthlyFinancials[$month]['income'] += (float) $rec->$amountField;
                    } else {
                        $monthlyFinancials[$month]['expense'] += (float) $rec->$amountField;
                    }
                }
            }

            // Apply date filters to both
            foreach ([$pendingQuery, $paidQuery] as $q) {
                if ($startDate && $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate]);
                } elseif ($startDate) {
                    $q->where('date', '>=', $startDate);
                } elseif ($endDate) {
                    $q->where('date', '<=', $endDate);
                }
            }

            $pendingSum = $pendingQuery->sum($amountField);
            $paidSum = $paidQuery->sum($amountField);

            if ($key === 'customer') {
                $financials['income_pending'] += $pendingSum;
                $financials['income_paid'] += $paidSum;
            } else {
                $financials['expense_pending'] += $pendingSum;
                $financials['expense_paid'] += $paidSum;
            }
        }

        return view('varsha.dashboard', [
            'roleCounts' => $roleCounts,
            'recordCounts' => $recordCounts,
            'roles' => config('varsha.roles', []),
            'modules' => $modules,
            'financials' => $financials,
            'filters' => $filters,
            'monthlyFinancials' => $monthlyFinancials,
        ]);
    }
}
