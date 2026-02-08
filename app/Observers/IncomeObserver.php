<?php

namespace App\Observers;

use App\Models\Income;

class IncomeObserver
{
    /**
     * Handle the Income "created" event.
     */
    public function created(Income $income): void
    {
        $this->recalculateProfitLoss($income);
    }

    /**
     * Handle the Income "updated" event.
     */
    public function updated(Income $income): void
    {
        $this->recalculateProfitLoss($income);
    }

    /**
     * Handle the Income "deleted" event.
     */
    public function deleted(Income $income): void
    {
        $this->recalculateProfitLoss($income);
    }

    /**
     * Handle the Income "restored" event.
     */
    public function restored(Income $income): void
    {
        $this->recalculateProfitLoss($income);
    }

    /**
     * Handle the Income "force deleted" event.
     */
    public function forceDeleted(Income $income): void
    {
        $this->recalculateProfitLoss($income);
    }

    /**
     * Recalculate profit/loss for the project
     */
    private function recalculateProfitLoss(Income $income): void
    {
        if ($income->project) {
            $income->project->calculateProfitLoss();
        }
    }
}
