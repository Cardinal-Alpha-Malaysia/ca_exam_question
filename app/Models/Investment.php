<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Investment extends Model
{
    public $incrementing = false;

    protected $keyType = 'integer';

    protected $fillable = [
        'id',
        'uid',
        'start_date',
        'capital_amount',
        'status',
        'fund_id',
        'investor_id',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'capital_amount' => 'decimal:4',
        ];
    }

    public function fund(): BelongsTo
    {
        return $this->belongsTo(Fund::class);
    }

    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class);
    }
}
