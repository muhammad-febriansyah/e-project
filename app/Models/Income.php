<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\IncomeProgress;
use App\Models\IncomeDisbursement;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'type',
        'item_name',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'income_date',
        'payment_method',
        'income_source',
        'status',
        'file_path',
        'notes',
    ];

    protected $casts = [
        'type' => 'string',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2',
        'income_date' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Relation managers support: list other incomes in the same project.
    public function progressIncomes(): HasMany
    {
        return $this->hasMany(Income::class, 'project_id', 'project_id')
            ->where('type', 'progress');
    }

    public function pencairanIncomes(): HasMany
    {
        return $this->hasMany(Income::class, 'project_id', 'project_id')
            ->where('type', 'pencairan');
    }

    // Progress records from the new income_progresses table, by project
    public function incomeProgresses(): HasMany
    {
        return $this->hasMany(IncomeProgress::class, 'project_id', 'project_id');
    }

    // Disbursement records from the new income_disbursements table, by project
    public function incomeDisbursements(): HasMany
    {
        return $this->hasMany(IncomeDisbursement::class, 'project_id', 'project_id');
    }
}
