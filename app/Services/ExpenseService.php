<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class ExpenseService
{
    /**
     * Tworzy nowy rekord kosztu w ramach transakcji bazodanowej.
     * Transakcja - przy błędzie żaden zapis nie pozostaje.
     */
    public function storeExpense($userId, array $data): Expense
    {
        return DB::transaction(function () use ($userId, $data) {
            return Expense::create([
                'user_id'         => $userId,
                'contractor_id'   => $data['contractor_id'] ?? null,
                'category_id'     => $data['category_id'],
                'expense_date'    => $data['expense_date'],
                'document_number' => $data['document_number'],
                'amount'          => $data['amount'],
                'description'     => $data['description'] ?? null,
            ]);
        });
    }

    /**
     * Aktualizuje istniejący rekord kosztu w ramach transakcji bazodanowej.
     */
    public function updateExpense(Expense $expense, array $data): Expense
    {
        return DB::transaction(function () use ($expense, $data) {
            $expense->update([
                'contractor_id'   => $data['contractor_id'] ?? null,
                'category_id'     => $data['category_id'],
                'expense_date'    => $data['expense_date'],
                'document_number' => $data['document_number'],
                'amount'          => $data['amount'],
                'description'     => $data['description'] ?? null,
            ]);

            return $expense;
        });
    }
}
