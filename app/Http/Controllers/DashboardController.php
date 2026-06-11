<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expense;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $userId = Auth::id();
        $now    = Carbon::now();

        // Pobieranie ustawień z bazy
        $settings     = SystemSetting::whereIn('setting_key', ['min_wage', 'income_limit_multiplier', 'limit_period'])
            ->pluck('setting_value', 'setting_key');

        $baseAmount   = (float) ($settings['min_wage'] ?? 4806.00);
        $multiplier   = (float) ($settings['income_limit_multiplier'] ?? 2.25);
        $limitPeriod  = $settings['limit_period'] ?? 'quarter';
        $limit = $baseAmount * $multiplier;

        // Dynamiczne daty okresu rozliczeniowego
        [$periodStart, $periodEnd] = $this->getPeriodDates($now, $limitPeriod);

        // Przychody w wybranym okresie
        $periodIncomes = Income::where('user_id', $userId)
            ->whereBetween('sale_date', [$periodStart, $periodEnd])
            ->sum('total_amount');

        // Koszty w wybranym okresie
        $periodExpenses = Expense::where('user_id', $userId)
            ->whereBetween('expense_date', [$periodStart, $periodEnd])
            ->sum('amount');

        $netProfit = $periodIncomes - $periodExpenses;

        // Przychody w całym roku
        $yearIncomes = Income::where('user_id', $userId)
            ->whereYear('sale_date', $now->year)
            ->sum('total_amount');

        // Pasek postępu limitu
        $isLimitExceeded = $periodIncomes > $limit;
        $limitDifference = abs($limit - $periodIncomes);
        $limitPercentage = $limit > 0 ? ($periodIncomes / $limit) * 100 : 0;

        // Dane do wykresu miesięcznego
        $monthlyIncomesRaw = Income::selectRaw('EXTRACT(MONTH FROM sale_date) as month, SUM(total_amount) as sum')
            ->where('user_id', $userId)
            ->whereYear('sale_date', $now->year)
            ->groupBy('month')
            ->pluck('sum', 'month')
            ->toArray();

        $monthlyIncomes = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyIncomes[$i] = $monthlyIncomesRaw[$i] ?? 0;
        }

        // Ostatnie przychody
        $recentIncomes = Income::with(['contractor', 'category'])
            ->where('user_id', $userId)
            ->orderByDesc('sale_date')
            ->take(5)
            ->get();

        $currentYear = $now->year;

        return view('user.dashboard', compact(
            'periodIncomes',
            'limit',
            'limitPeriod',
            'isLimitExceeded',
            'limitDifference',
            'limitPercentage',
            'periodExpenses',
            'netProfit',
            'yearIncomes',
            'monthlyIncomes',
            'recentIncomes',
            'currentYear',
            'now'
        ));
    }

    /**
     * Zwraca daty początku i końca okresu rozliczeniowego.
     */
    private function getPeriodDates(Carbon $now, string $period): array
    {
        return match ($period) {
            'month'   => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ],
            'year'    => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
            ],
            default   => [ // quarter
                $now->copy()->firstOfQuarter(),
                $now->copy()->lastOfQuarter(),
            ],
        };
    }
}
