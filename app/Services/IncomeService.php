<?php

namespace App\Services;

use App\Models\Income;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class IncomeService
{
    public function storeIncome($userId, array $data)
    {
        // Rozpoczęcie transakcji bazy danych
        return DB::transaction(function () use ($userId, $data) {

            // 1. Obliczenie łącznej kwoty faktury na podstawie jej pozycji
            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $totalAmount += ($item['quantity'] * $item['unit_price']);
            }

            // 2. Weryfikacja limitu kwartalnego (dla nowej faktury)
            $this->checkPeriodLimit($userId, $data['sale_date'], $totalAmount);

            // 3. Zapis Nagłówka Przychodu
            $income = Income::create([
                'user_id'         => $userId,
                'contractor_id'   => $data['contractor_id'],
                'category_id'     => $data['category_id'],
                'sale_date'       => $data['sale_date'],
                'document_number' => $data['document_number'],
                'total_amount'    => $totalAmount,
                'description'     => $data['description'] ?? null,
            ]);

            // 4. Zapis Pozycji Przychodu (relacja HasMany)
            foreach ($data['items'] as $item) {
                $income->items()->create($item);
            }

            return $income;
        });
    }

    public function updateIncome(Income $income, array $data)
    {
        // Wszystkie operacje zamknięte w bezpiecznej transakcji
        return DB::transaction(function () use ($income, $data) {

            // 1. Przeliczenie nowej kwoty całkowitej
            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $totalAmount += ($item['quantity'] * $item['unit_price']);
            }

            // 2. Sprawdzenie limitu, ale POMIJAMY obecną wersję faktury w kalkulacji bazy
            $this->checkPeriodLimit($income->user_id, $data['sale_date'], $totalAmount, $income->id);

            // 3. Aktualizacja nagłówka dokumentu
            $income->update([
                'contractor_id'   => $data['contractor_id'],
                'category_id'     => $data['category_id'],
                'sale_date'       => $data['sale_date'],
                'document_number' => $data['document_number'],
                'total_amount'    => $totalAmount,
                'description'     => $data['description'] ?? null,
            ]);

            // 4. Czyszczenie starych pozycji i dodawanie zaktualizowanych
            $income->items()->delete();
            foreach ($data['items'] as $item) {
                $income->items()->create($item);
            }

            return $income;
        });
    }

    private function checkPeriodLimit($userId, $saleDate, $newAmount, $excludeIncomeId = null)
    {
        $settings = SystemSetting::whereIn('setting_key', ['min_wage', 'income_limit_multiplier', 'limit_period'])
            ->pluck('setting_value', 'setting_key');

        $minWage     = (float) ($settings['min_wage'] ?? 4806.00);
        $multiplier  = (float) ($settings['income_limit_multiplier'] ?? 2.25);
        $limitPeriod = $settings['limit_period'] ?? 'quarter';

        $limit = $minWage * $multiplier;

        $date = Carbon::parse($saleDate);

        [$periodStart, $periodEnd] = match ($limitPeriod) {
            'month' => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()],
            'year'  => [$date->copy()->startOfYear(),  $date->copy()->endOfYear()],
            default => [$date->copy()->firstOfQuarter(), $date->copy()->lastOfQuarter()],
        };

        $query = Income::where('user_id', $userId)
            ->whereBetween('sale_date', [$periodStart, $periodEnd]);

        if ($excludeIncomeId) {
            $query->where('id', '!=', $excludeIncomeId);
        }

        $currentSum = $query->sum('total_amount');

        if (($currentSum + $newAmount) > $limit) {
            $periodLabel = match ($limitPeriod) {
                'month' => 'miesięcznego',
                'year'  => 'rocznego',
                default => 'kwartalnego',
            };

            session()->flash('warning', "UWAGA: Ten przychód spowodował przekroczenie {$periodLabel} limitu działalności nierejestrowanej! Dozwolony limit: " . number_format($limit, 2, ',', ' ') . " zł.");
        }
    }
}
