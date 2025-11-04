<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTerm extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentTermFactory> */
    use HasFactory;

    protected $fillable = [
        'project_id',
        'term_number',
        'term_name',
        'percentage',
        'amount',
        'due_date',
        'payment_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'percentage' => 'decimal:2',
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
