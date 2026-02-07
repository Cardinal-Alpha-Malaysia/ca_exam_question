<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fund extends Model
{
    public $incrementing = false;

    protected $keyType = 'integer';

    protected $fillable = [
        'id',
        'name',
        'created_at',
        'updated_at',
    ];

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class, 'fund_id');
    }
}
