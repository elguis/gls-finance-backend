<?php

namespace App\Repositories;

use App\Interfaces\PlanRepositoryInterface;
use App\Models\Plan;

class PlanRepository implements PlanRepositoryInterface
{
    /**
     * Retourne tous les plans.
     */
    public function all()
    {
        return Plan::latest()->get();
    }

    /**
     * Crée un plan.
     */
    public function create(array $data): Plan
    {
        return Plan::create($data);
    }

    /**
     * Met à jour un plan.
     */
    public function update(Plan $plan, array $data): Plan
    {
        $plan->update($data);

        return $plan->fresh();
    }

    /**
     * Supprime un plan.
     */
    public function delete(Plan $plan): bool
    {
        return $plan->delete();
    }
}
