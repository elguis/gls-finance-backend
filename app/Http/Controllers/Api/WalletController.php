<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{

    /**
     * Afficher le portefeuille utilisateur
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'wallet' => $user->wallet,
        ]);
    }



    /**
     * Historique des transactions
     */
    public function transactions(Request $request)
    {
        $user = $request->user();

        $transactions = $user
            ->transactions()
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'transactions' => $transactions,
        ]);
    }
}
