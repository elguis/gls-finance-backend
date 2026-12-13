<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use App\Services\PlanService;
use App\Http\Requests\PlanRequest;

class PlanController extends Controller
{
    public function __construct(
    protected PlanService $planService
) {}
    /**
     * Liste de tous les plans
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->planService->all()
        ]);
    }

    /**
     * Créer un plan
     */
    public function store(PlanRequest $request)
    {
        $validated = $request->validated();

        $plan = $this->planService->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Plan créé avec succès.',
            'data' => $plan
        ], 201);
    }

    /**
     * Afficher un plan
     */
    public function show(Plan $plan)
    {
        return response()->json([
            'success' => true,
            'data' => $plan
        ]);
    }

    /**
     * Modifier un plan
     */
    public function update(PlanRequest $request, Plan $plan)
    {
        $validated = $request->validated();

        $plan = $this->planService->update($plan, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Plan modifié avec succès.',
            'data' => $plan
        ]);
    }

    /**
     * Supprimer un plan
     */
    public function destroy(Plan $plan)
    {
        $this->planService->delete($plan);

        return response()->json([
            'success' => true,
            'message' => 'Plan supprimé avec succès.'
        ]);
    }
}
