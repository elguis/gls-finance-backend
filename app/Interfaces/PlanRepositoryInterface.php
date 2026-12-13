<?php

namespace App\Interfaces;

use App\Models\Plan;

interface PlanRepositoryInterface
{
    public function all();

    public function create(array $data): Plan;

    public function update(Plan $plan, array $data): Plan;

    public function delete(Plan $plan): bool;
}
