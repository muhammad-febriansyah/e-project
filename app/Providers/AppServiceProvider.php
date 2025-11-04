<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\PaymentTerm;
use App\Observers\ExpenseObserver;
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
    }
}
