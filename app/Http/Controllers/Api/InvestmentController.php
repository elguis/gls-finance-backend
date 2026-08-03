<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\Plan;
use App\Services\InvestmentService;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{

    public function __construct(
        protected InvestmentService $investmentService
    ) {
    }


    /**
     * Liste des investissements de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $investments = $request->user()
            ->investments()
            ->with('plan')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $investments
        ]);
    }


    /**
     * Créer un investissement
     */
    public function store(Request $request)
    {
        $request->validate([
            'plan_id' => [
                'required',
                'exists:plans,id'
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0'
            ],
        ]);

        $plan = Plan::findOrFail(
            $request->plan_id
        );

        try {
            $investment = $this->investmentService
                ->createInvestment(
                    $request->user(),
                    $plan,
                    $request->amount
                );

            return response()->json([
                'success' => true,
                'message' => 'Investissement créé avec succès.',
                'data' => $investment
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Voir un investissement précis
     */
    public function show(Request $request, $id)
    {
        $investment = $request->user()
            ->investments()
            ->with('plan')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $investment
        ]);
    }

    public function myInvestments(Request $request)
    {
        $investments = Investment::with('plan')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $investments
        ]);
    }

    public function dashboard(Request $request)
    {
        $userId = $request->user()->id;

        $investments = Investment::where('user_id', $userId);

        return response()->json([
            'success' => true,
            'data' => [
                'total_investments' => $investments->count(),

                'total_invested' => $investments->sum('amount'),

                'total_earned' => $investments->sum('earned'),

                'expected_profit' => $investments->sum('total_gain'),

                'active_investments' => $investments
                    ->where('status', 'active')
                    ->count(),

                'completed_investments' => $investments
                    ->where('status', 'completed')
                    ->count(),
            ]
        ]);
    }
}
