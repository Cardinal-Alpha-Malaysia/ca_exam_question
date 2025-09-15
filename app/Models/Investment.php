<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Investment extends Model
{
    use HasFactory;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'capital_amount' => 'decimal:2',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uid',
        'start_date',
        'capital_amount',
        'status',
        'fund_id',
        'investor_id',
    ];

    /**
     * Get the fund that this investment belongs to.
     */
    public function fund(): BelongsTo
    {
        return $this->belongsTo(Fund::class);
    }

    /**
     * Get the investor that owns this investment.
     */
    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class);
    }
}


