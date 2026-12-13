<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WithdrawService;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{

    public function __construct(
        protected WithdrawService $withdrawService
    ) {}


    /**
     * Demande de retrait
     */
    public function store(Request $request)
    {

        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:1000'
            ]
        ]);


        $withdrawal = $this->withdrawService
            ->createWithdrawal(
                $request->user(),
                $request->amount
            );


        return response()->json([
            'success' => true,
            'message' => 'Demande de retrait créée.',
            'data' => $withdrawal
        ], 201);

    }



    /**
     * Liste des retraits utilisateur
     */
    public function index(Request $request)
    {

        $withdrawals = $request->user()
            ->withdrawals()
            ->latest()
            ->paginate(20);


        return response()->json([
            'success' => true,
            'data' => $withdrawals
        ]);

    }

}
