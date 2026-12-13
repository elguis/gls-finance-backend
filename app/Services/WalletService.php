<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class WalletService
{

    /**
     * Créditer un portefeuille
     */
    public function credit(
        User $user,
        float $amount,
        string $type,
        ?string $description = null
    ) {

        return DB::transaction(function () use (
            $user,
            $amount,
            $type,
            $description
        ) {

            $wallet = $user->wallet()->lockForUpdate()->first();

            if (!$wallet) {
                throw new \Exception('Portefeuille introuvable');
            }

            $before = $wallet->balance;
            $wallet->balance += $amount;
            $wallet->save();


            return Transaction::create([
                'user_id' => $user->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $wallet->balance,
                'reference' => uniqid('TXN_'),
                'description' => $description,

            ]);

        });

    }



    /**
     * Débiter un portefeuille
     */
    public function debit(
        User $user,
        float $amount,
        string $type,
        ?string $description = null
    ) {

        return DB::transaction(function () use (
            $user,
            $amount,
            $type,
            $description
        ) {
            $wallet = $user->wallet()->lockForUpdate()->first();

            if (!$wallet) {
                throw new \Exception('Portefeuille introuvable');
            }

            if ($wallet->balance < $amount) {

                throw new \Exception(
                    'Solde insuffisant'
                );
            }

            $before = $wallet->balance;

            $wallet->balance -= $amount;
            $wallet->save();

            return Transaction::create([
                'user_id' => $user->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $wallet->balance,
                'reference' => uniqid('TXN_'),
                'description' => $description,
            ]);
        });
    }
}
