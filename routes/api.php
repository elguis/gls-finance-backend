<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\WithdrawController as AdminWithdrawController;
use App\Http\Controllers\Api\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Api\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepositController;
use App\Http\Controllers\Api\InvestmentController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WithdrawController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReferralController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;



/*
|--------------------------------------------------------------------------
| Routes auth
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::get(
        '/investments',
        [InvestmentController::class, 'index']
    );

    Route::post(
        '/investments',
        [InvestmentController::class, 'store']
    );

    Route::get(
        '/investments/{id}',
        [InvestmentController::class, 'show']
    );

    Route::get(
        '/my-investments',
        [InvestmentController::class, 'myInvestments']
    );

    Route::get(
        '/investment-dashboard',
        [InvestmentController::class, 'dashboard']
    );

    Route::post(
        '/withdrawals',
        [WithdrawController::class, 'store']
    );


    Route::get(
        '/withdrawals',
        [WithdrawController::class, 'index']
    );

    Route::get(
        '/deposits',
        [DepositController::class, 'index']
    );

    Route::post(
        '/deposits',
        [DepositController::class, 'store']
    );

    Route::get('/wallet',
        [WalletController::class, 'index']
    );


    Route::get('/wallet/transactions',
        [WalletController::class, 'transactions']
    );

    Route::get('/referrals', [ReferralController::class, 'index']);

    // Retourne l'utilisateur connecté
    Route::get('/me', function (Request $request) {

        $user = $request->user();
        $data = $user->toArray();
        $data['is_admin'] = $user->hasRole('admin');

        return response()->json([
            'success' => true,
            'data' => $data
        ]);

    });

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);
});



/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:5,10');

Route::post('/verify-phone', [AuthController::class, 'verifyPhone'])->middleware('throttle:5,10');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:5,10');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,10');

Route::post(
    '/password/forgot',
    [PasswordResetController::class, 'forgotPassword']
)->middleware('throttle:5,10');

Route::post(
    '/password/verify',
    [PasswordResetController::class, 'verifyOtp']
);

Route::post(
    '/password/reset',
    [PasswordResetController::class, 'resetPassword']
);

Route::get('/plans', [PlanController::class, 'index']);
Route::get('/plans/{plan}', [PlanController::class, 'show']);


/*
|--------------------------------------------------------------------------
| Routes administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

    Route::apiResource('plans', AdminPlanController::class);

    Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/users', [AdminUserController::class, 'index']);

    Route::get(
        '/withdrawals',
        [AdminWithdrawController::class, 'index']
    );


    Route::post(
        '/withdrawals/{withdrawal}/approve',
        [AdminWithdrawController::class, 'approve']
    );


    Route::post(
        '/withdrawals/{withdrawal}/reject',
        [AdminWithdrawController::class, 'reject']
    );

    Route::get(
        '/deposits',
        [AdminDepositController::class, 'index']
    );

    Route::post(
        '/deposits/{deposit}/approve',
        [AdminDepositController::class, 'approve']
    );

    Route::post(
        '/deposits/{deposit}/reject',
        [AdminDepositController::class, 'reject']
    );
});
