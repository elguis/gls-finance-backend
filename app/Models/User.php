<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\Wallet;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'phone', 'password', 'phone_verified_at', 'referral_code',
'referred_by',])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phone_verified' => 'boolean',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
 * Les codes OTP de cet utilisateur
 */
    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Dépôts de l'utilisateur
     */
    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    /**
     * Parrain de l'utilisateur
     */
    public function sponsor()
    {
        return $this->belongsTo(
            User::class,
            'referred_by'
        );
    }


    /**
     * Filleuls de l'utilisateur
     */
    public function referrals()
    {
        return $this->hasMany(
            User::class,
            'referred_by'
        );
    }

    public function commissions()
    {
        return $this->hasMany(
            ReferralCommission::class
        );
    }
}
