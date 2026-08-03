<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'amount',
        'daily_gain',
        'total_gain',
        'earned',
        'start_date',
        'end_date',
        'status',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
