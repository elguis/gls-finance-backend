<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Services\DepositService;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    /**
     * Liste de tous les dépôts
     */
    public function index()
    {
        $deposits = Deposit::with('user')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $deposits,
        ]);
    }

    /**
     * Approuver un dépôt
     */
    public function approve(
        Deposit $deposit,
        DepositService $depositService
    ) {
        $deposit = $depositService->approve($deposit);

        return response()->json([
            'success' => true,
            'message' => 'Dépôt approuvé avec succès.',
            'data' => $deposit,
        ]);
    }

    /**
     * Rejeter un dépôt
     */
    public function reject(
        Request $request,
        Deposit $deposit,
        DepositService $depositService
    ) {
        $deposit = $depositService->reject(
            $deposit,
            $request->input('admin_note')
        );

        return response()->json([
            'success' => true,
            'message' => 'Dépôt rejeté.',
            'data' => $deposit,
        ]);
    }
}
