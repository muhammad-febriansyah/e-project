<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\IncomeProgress;
use App\Models\IncomeDisbursement;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'project_name',
        'client_name',
        'bidang',
        'description',
        'start_date',
        'end_date',
        'duration_days',
        'total_value',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_value' => 'decimal:2',
        'duration_days' => 'integer',
    ];

    public function paymentTerms(): HasMany
    {
        return $this->hasMany(PaymentTerm::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function projectDetails(): HasMany
    {
        return $this->hasMany(ProjectDetail::class);
    }

    public function profitLosses(): HasMany
    {
        return $this->hasMany(ProjectProfitLoss::class);
    }

    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    public function incomeProgresses(): HasMany
    {
        return $this->hasMany(IncomeProgress::class);
    }

    public function incomeDisbursements(): HasMany
    {
        return $this->hasMany(IncomeDisbursement::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_project');
    }

    // Calculated attributes for profit/loss
    public function getTotalRevenueAttribute(): float
    {
        $paymentTermsRevenue = $this->paymentTerms()
            ->where('status', 'paid')
            ->sum('amount') ?? 0;

        $incomesRevenue = $this->incomes()
            ->where('status', 'received')
            ->sum('amount') ?? 0;

        $incomeProgressesRevenue = $this->incomeProgresses()
            ->where('status', 'received')
            ->sum('amount') ?? 0;

        $incomeDisbursementsRevenue = $this->incomeDisbursements()
            ->where('status', 'received')
            ->sum('amount') ?? 0;

        return $paymentTermsRevenue + $incomesRevenue + $incomeProgressesRevenue + $incomeDisbursementsRevenue;
    }

    public function getTotalExpensesAttribute(): float
    {
        return $this->expenses()
            ->where('status', 'approved')
            ->sum('amount') ?? 0;
    }

    public function getGrossProfitAttribute(): float
    {
        return $this->total_revenue - $this->total_expenses;
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->total_revenue == 0) {
            return 0;
        }
        return ($this->gross_profit / $this->total_revenue) * 100;
    }

    // Method to calculate and save profit/loss
    public function calculateProfitLoss(): ProjectProfitLoss
    {
        return $this->profitLosses()->updateOrCreate(
            ['project_id' => $this->id],
            [
                'total_revenue' => $this->total_revenue,
                'total_expenses' => $this->total_expenses,
                'gross_profit' => $this->gross_profit,
                'profit_margin' => $this->profit_margin,
                'calculated_at' => now(),
            ]
        );
    }
}
