<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Investor extends Model
{
    public $incrementing = false;

    protected $keyType = 'integer';

    protected $fillable = [
        'id',
        'name',
        'email',
        'contact_number',
        'created_at',
        'updated_at',
    ];

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class, 'investor_id');
    }
}
