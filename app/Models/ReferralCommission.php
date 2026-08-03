<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralCommission extends Model
{

    protected $fillable = [
        'user_id',
        'referred_user_id',
        'type',
        'amount',
        'percentage',
        'description',
    ];


    // Parrain
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }


    // Filleul
    public function referredUser()
    {
        return $this->belongsTo(
            User::class,
            'referred_user_id'
        );
    }
}
