<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomeDisbursement extends Model
{
    use HasFactory;

    protected $table = 'income_disbursements';

    protected $fillable = [
        'project_id',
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
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2',
        'income_date' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}

