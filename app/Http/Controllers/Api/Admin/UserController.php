<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminUserService;

class UserController extends Controller
{
    public function __construct(
        protected AdminUserService $userService
    ) {}

    /**
     * Liste des utilisateurs
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->userService->all()
        ]);
    }
}
