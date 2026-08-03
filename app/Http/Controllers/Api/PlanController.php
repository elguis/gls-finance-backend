<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Afficher tous les plans
     */
    public function index()
    {
        $plans = Plan::all();

        return response()->json([
            'plans' => $plans
        ]);
    }


    /**
     * Afficher un plan précis
     */
    public function show(Plan $plan)
    {
        return response()->json([
            'plan' => $plan
        ]);
    }


    /**
     * Créer un plan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'duration' => 'required|integer|min:1',
            'daily_percentage' => 'required|numeric|min:0',
            'status' => 'boolean',
        ]);

        $plan = Plan::create($validated);

        return response()->json([
            'message' => 'Plan créé avec succès',
            'plan' => $plan
        ], 201);
    }


    /**
     * Modifier un plan
     */
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'min_amount' => 'sometimes|numeric|min:0',
            'max_amount' => 'sometimes|numeric|gte:min_amount',
            'duration' => 'sometimes|integer|min:1',
            'daily_percentage' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|boolean',
        ]);

        $plan->update($validated);

        return response()->json([
            'message' => 'Plan modifié avec succès',
            'plan' => $plan
        ]);
    }

    /**
     * Supprimer un plan
     */
    public function destroy(Plan $plan)
    {
        $plan->delete();

        return response()->json([
            'message' => 'Plan supprimé avec succès'
        ]);
    }
}
