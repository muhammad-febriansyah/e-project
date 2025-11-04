<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'category_id',
        'expense_name',
        'item_name',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'expense_date',
        'vendor_name',
        'receipt_number',
        'payment_method',
        'status',
        'file_path',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    protected static function booted(): void
    {
        static::saving(function (Expense $expense) {
            if (empty($expense->expense_name) && !empty($expense->item_name)) {
                $expense->expense_name = $expense->item_name;
            }
        });
    }
}
