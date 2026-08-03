<?php

namespace App\Models;

use App\Models\Investment;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'min_amount',
        'max_amount',
        'duration',
        'daily_percentage',
        'status',
    ];

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
}
