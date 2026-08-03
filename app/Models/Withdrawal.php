<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'reference',
        'admin_note',
    ];


    /**
     * Utilisateur propriétaire du retrait
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
