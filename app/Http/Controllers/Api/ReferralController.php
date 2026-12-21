<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReferralService;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function __construct(
        protected ReferralService $referralService
    ) {}

    public function index(Request $request)
    {
        $data = $this->referralService->getReferralData($request->user());

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
