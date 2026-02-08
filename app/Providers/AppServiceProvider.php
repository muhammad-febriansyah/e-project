<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\Income;
use App\Models\IncomeProgress;
use App\Models\IncomeDisbursement;
use App\Models\PaymentTerm;
use App\Observers\ExpenseObserver;
use App\Observers\IncomeObserver;
use App\Observers\IncomeProgressObserver;
use App\Observers\IncomeDisbursementObserver;
use App\Observers\PaymentTermObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PaymentTerm::observe(PaymentTermObserver::class);
        Expense::observe(ExpenseObserver::class);
        Income::observe(IncomeObserver::class);
        IncomeProgress::observe(IncomeProgressObserver::class);
        IncomeDisbursement::observe(IncomeDisbursementObserver::class);
    }
}
