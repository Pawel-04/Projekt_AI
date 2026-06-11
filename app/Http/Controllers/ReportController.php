<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())->where('type', 'income')->get();
        // Ładujemy czysty formularz, bez podglądu na start
        return view('records.index', compact('categories'));
    }

    public function generateSalesRegister(Request $request)
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $periodName = ucfirst($startDate->locale('pl')->translatedFormat('F Y'));

        switch ($request->period_type) {
            case 'month':
                $startDate = Carbon::createFromDate($request->year_for_month, $request->month, 1)->startOfMonth();
                $endDate = $startDate->copy()->endOfMonth();
                $periodName = ucfirst($startDate->locale('pl')->translatedFormat('F Y'));
                break;
            case 'quarter':
                $startDate = Carbon::createFromDate($request->year_for_quarter, ($request->quarter * 3) - 2, 1)->startOfQuarter();
                $endDate = $startDate->copy()->endOfQuarter();
                $periodName = $request->quarter . ' Kwartał ' . $request->year_for_quarter;
                break;
            case 'year':
                $startDate = Carbon::createFromDate($request->year_only, 1, 1)->startOfYear();
                $endDate = $startDate->copy()->endOfYear();
                $periodName = 'Rok ' . $request->year_only;
                break;
            case 'custom':
                $startDate = Carbon::parse($request->date_from)->startOfDay();
                $endDate = Carbon::parse($request->date_to)->endOfDay();
                $periodName = $startDate->format('d.m.Y') . ' - ' . $endDate->format('d.m.Y');
                break;
        }

        $query = Income::where('user_id', Auth::id())
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date', 'asc');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $incomes = $query->get();

        $limitPeriod = \App\Models\SystemSetting::where('setting_key', 'limit_period')->value('setting_value') ?? 'quarter';

        $periodGroupStart = match ($limitPeriod) {
            'month' => $startDate->copy()->startOfMonth(),
            'year'  => $startDate->copy()->startOfYear(),
            default => $startDate->copy()->startOfQuarter(),
        };

        $previousSum = Income::where('user_id', Auth::id())
            ->where('sale_date', '>=', $periodGroupStart)
            ->where('sale_date', '<', $startDate)
            ->sum('total_amount');

        $runningTotal = $previousSum;
        foreach ($incomes as $income) {
            $runningTotal += $income->total_amount;
            $income->running_total = $runningTotal;
        }

        $totalInPeriod = $incomes->sum('total_amount');

        // Jeśli kliknięto "Podgląd", zwracamy widok z nowymi danymi
        if ($request->action === 'preview') {
            $categories = Category::where('user_id', Auth::id())->where('type', 'income')->get();
            $showPreview = true;
            return view('records.index', compact('categories', 'incomes', 'periodName', 'totalInPeriod', 'showPreview'));
        }

        // Jeśli kliknięto "PDF" (lub cokolwiek innego), generujemy plik
        $data = [
            'incomes' => $incomes,
            'periodName' => $periodName,
            'totalInPeriod' => $totalInPeriod,
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('records.sales_register_pdf', $data);
        return $pdf->download('Sales_Register_' . str_replace(' ', '_', $periodName) . '.pdf');
    }
}
