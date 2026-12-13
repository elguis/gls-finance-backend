<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Services\DepositService;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    /**
     * Liste des dépôts de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $deposits = $request->user()
            ->deposits()
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $deposits,
        ]);
    }

    /**
     * Créer une demande de dépôt
     */
    public function store(
        Request $request,
        DepositService $depositService
    ) {

        $validated = $request->validate([
            'amount' => 'required|numeric|min:100',
            'method' => 'required|in:orange_money,mtn_momo',
        ]);

        $deposit = $depositService->create(
            $request->user(),
            $validated['amount'],
            $validated['method']
        );

        return response()->json([
            'success' => true,
            'message' => 'Demande de dépôt créée avec succès.',
            'data' => $deposit,
        ], 201);
    }
}
