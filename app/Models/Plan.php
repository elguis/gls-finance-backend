<?php

namespace App\Models;

use App\Models\Investment;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'duration',
        'daily_percentage',
        'status',
    ];

        protected $casts = [
        'status' => 'boolean',
    ];

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
}
