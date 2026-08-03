<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    /**
     * Champs autorisés en création
     */
    protected $fillable = [
        'user_id',
        'phone',
        'code',
        'expires_at',
        'verified_at',
    ];


    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
