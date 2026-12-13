<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Services\AdminWithdrawService;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{

    public function __construct(
        protected AdminWithdrawService $withdrawService
    ) {}



    /**
     * Liste des demandes de retrait
     */
    public function index()
    {
        $withdrawals = Withdrawal::with('user')
            ->latest()
            ->paginate(20);


        return response()->json([
            'success' => true,
            'data' => $withdrawals
        ]);
    }



    /**
     * Approuver un retrait
     */
    public function approve(
        Withdrawal $withdrawal
    ) {

        $result = $this->withdrawService
            ->approve($withdrawal);


        return response()->json([
            'success' => true,
            'message' => 'Retrait approuvé.',
            'data' => $result
        ]);

    }



    /**
     * Refuser un retrait
     */
    public function reject(
        Request $request,
        Withdrawal $withdrawal
    ) {

        $request->validate([
            'note' => 'nullable|string'
        ]);


        $result = $this->withdrawService
            ->reject(
                $withdrawal,
                $request->note
            );


        return response()->json([
            'success' => true,
            'message' => 'Retrait refusé.',
            'data' => $result
        ]);

    }

}
