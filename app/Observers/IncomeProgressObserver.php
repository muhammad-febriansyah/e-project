<?php

namespace App\Observers;

use App\Models\IncomeProgress;

class IncomeProgressObserver
{
    /**
     * Handle the IncomeProgress "created" event.
     */
    public function created(IncomeProgress $incomeProgress): void
    {
        $this->recalculateProfitLoss($incomeProgress);
    }

    /**
     * Handle the IncomeProgress "updated" event.
     */
    public function updated(IncomeProgress $incomeProgress): void
    {
        $this->recalculateProfitLoss($incomeProgress);
    }

    /**
     * Handle the IncomeProgress "deleted" event.
     */
    public function deleted(IncomeProgress $incomeProgress): void
    {
        $this->recalculateProfitLoss($incomeProgress);
    }

    /**
     * Handle the IncomeProgress "restored" event.
     */
    public function restored(IncomeProgress $incomeProgress): void
    {
        $this->recalculateProfitLoss($incomeProgress);
    }

    /**
     * Handle the IncomeProgress "force deleted" event.
     */
    public function forceDeleted(IncomeProgress $incomeProgress): void
    {
        $this->recalculateProfitLoss($incomeProgress);
    }

    /**
     * Recalculate profit/loss for the project
     */
    private function recalculateProfitLoss(IncomeProgress $incomeProgress): void
    {
        if ($incomeProgress->project) {
            $incomeProgress->project->calculateProfitLoss();
        }
    }
}
