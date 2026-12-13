<?php

namespace App\Services;

use App\Interfaces\PlanRepositoryInterface;
use App\Models\Plan;
use Illuminate\Support\Facades\DB;

class PlanService
{
    public function __construct(
        protected PlanRepositoryInterface $planRepository
    ) {}

    /**
     * Retourne tous les plans.
     */
    public function all()
    {
        return $this->planRepository->all();
    }

    /**
     * Crée un plan.
     */
    public function create(array $data): Plan
    {
        return DB::transaction(function () use ($data) {
            return $this->planRepository->create($data);
        });
    }

    /**
     * Met à jour un plan.
     */
    public function update(Plan $plan, array $data): Plan
    {
        return DB::transaction(function () use ($plan, $data) {
            return $this->planRepository->update($plan, $data);
        });
    }

    /**
     * Supprime un plan.
     */
    public function delete(Plan $plan): bool
    {
        return DB::transaction(function () use ($plan) {
            return $this->planRepository->delete($plan);
        });
    }
}
