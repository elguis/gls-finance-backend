<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\WithdrawController as AdminWithdrawController;
use App\Http\Controllers\Api\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepositController;
use App\Http\Controllers\Api\InvestmentController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WithdrawController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Routes auth
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('plans', PlanController::class);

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

    // Retourne l'utilisateur connecté
    Route::get('/me', function (Request $request) {

        return response()->json([
            'success' => true,
            'data' => $request->user()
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

Route::post('/register',[AuthController::class, 'register']);

Route::post('/verify-phone', [AuthController::class, 'verifyPhone']);

Route::post('/login', [AuthController::class, 'login']);

Route::post(
    '/password/forgot',
    [PasswordResetController::class, 'forgotPassword']
);

Route::post(
    '/password/verify',
    [PasswordResetController::class, 'verifyOtp']
);

Route::post(
    '/password/reset',
    [PasswordResetController::class, 'resetPassword']
);


/*
|--------------------------------------------------------------------------
| Routes administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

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
