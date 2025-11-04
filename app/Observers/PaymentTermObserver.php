<?php

namespace App\Observers;

use App\Models\PaymentTerm;

class PaymentTermObserver
{
    /**
     * Handle the PaymentTerm "created" event.
     */
    public function created(PaymentTerm $paymentTerm): void
    {
        $this->recalculateProfitLoss($paymentTerm);
    }

    /**
     * Handle the PaymentTerm "updated" event.
     */
    public function updated(PaymentTerm $paymentTerm): void
    {
        $this->recalculateProfitLoss($paymentTerm);
    }

    /**
     * Handle the PaymentTerm "deleted" event.
     */
    public function deleted(PaymentTerm $paymentTerm): void
    {
        $this->recalculateProfitLoss($paymentTerm);
    }

    /**
     * Handle the PaymentTerm "restored" event.
     */
    public function restored(PaymentTerm $paymentTerm): void
    {
        $this->recalculateProfitLoss($paymentTerm);
    }

    /**
     * Handle the PaymentTerm "force deleted" event.
     */
    public function forceDeleted(PaymentTerm $paymentTerm): void
    {
        $this->recalculateProfitLoss($paymentTerm);
    }

    /**
     * Recalculate profit/loss for the project
     */
    private function recalculateProfitLoss(PaymentTerm $paymentTerm): void
    {
        if ($paymentTerm->project) {
            $paymentTerm->project->calculateProfitLoss();
        }
    }
}
