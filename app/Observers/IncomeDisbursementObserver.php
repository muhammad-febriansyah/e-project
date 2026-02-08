<?php

namespace App\Observers;

use App\Models\IncomeDisbursement;

class IncomeDisbursementObserver
{
    /**
     * Handle the IncomeDisbursement "created" event.
     */
    public function created(IncomeDisbursement $incomeDisbursement): void
    {
        $this->recalculateProfitLoss($incomeDisbursement);
    }

    /**
     * Handle the IncomeDisbursement "updated" event.
     */
    public function updated(IncomeDisbursement $incomeDisbursement): void
    {
        $this->recalculateProfitLoss($incomeDisbursement);
    }

    /**
     * Handle the IncomeDisbursement "deleted" event.
     */
    public function deleted(IncomeDisbursement $incomeDisbursement): void
    {
        $this->recalculateProfitLoss($incomeDisbursement);
    }

    /**
     * Handle the IncomeDisbursement "restored" event.
     */
    public function restored(IncomeDisbursement $incomeDisbursement): void
    {
        $this->recalculateProfitLoss($incomeDisbursement);
    }

    /**
     * Handle the IncomeDisbursement "force deleted" event.
     */
    public function forceDeleted(IncomeDisbursement $incomeDisbursement): void
    {
        $this->recalculateProfitLoss($incomeDisbursement);
    }

    /**
     * Recalculate profit/loss for the project
     */
    private function recalculateProfitLoss(IncomeDisbursement $incomeDisbursement): void
    {
        if ($incomeDisbursement->project) {
            $incomeDisbursement->project->calculateProfitLoss();
        }
    }
}
