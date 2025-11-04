<?php

namespace App\Observers;

use App\Models\Expense;

class ExpenseObserver
{
    /**
     * Handle the Expense "created" event.
     */
    public function created(Expense $expense): void
    {
        $this->recalculateProfitLoss($expense);
    }

    /**
     * Handle the Expense "updated" event.
     */
    public function updated(Expense $expense): void
    {
        $this->recalculateProfitLoss($expense);
    }

    /**
     * Handle the Expense "deleted" event.
     */
    public function deleted(Expense $expense): void
    {
        $this->recalculateProfitLoss($expense);
    }

    /**
     * Handle the Expense "restored" event.
     */
    public function restored(Expense $expense): void
    {
        $this->recalculateProfitLoss($expense);
    }

    /**
     * Handle the Expense "force deleted" event.
     */
    public function forceDeleted(Expense $expense): void
    {
        $this->recalculateProfitLoss($expense);
    }

    /**
     * Recalculate profit/loss for the project
     */
    private function recalculateProfitLoss(Expense $expense): void
    {
        if ($expense->project) {
            $expense->project->calculateProfitLoss();
        }
    }
}
