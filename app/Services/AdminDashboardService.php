<?php

namespace App\Services;

use App\Models\User;
use App\Models\Investment;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;

class AdminDashboardService
{

    public function statistics()
    {
        return [

            'users' => [
                'total' => User::count(),
            ],


            'investments' => [
                'count' => Investment::count(),

                'total_amount' => Investment::sum('amount'),

                'total_profits' => Investment::sum('earned'),

                'active' => Investment::where(
                    'status',
                    'active'
                )->count(),

                'completed' => Investment::where(
                    'status',
                    'completed'
                )->count(),
            ],


            'wallets' => [
                'total_balance' => Wallet::sum('balance'),
            ],


            'deposits' => [
                'pending' => Deposit::where(
                    'status',
                    'pending'
                )->count(),

                'total' => Deposit::sum('amount'),

                'completed' => Deposit::where(
                    'status',
                    'completed'
                )->sum('amount'),
            ],


            'withdrawals' => [
                'pending' => Withdrawal::where(
                    'status',
                    'pending'
                )->count(),

                'total' => Withdrawal::sum('amount'),

                'completed' => Withdrawal::where(
                    'status',
                    'completed'
                )->sum('amount'),
            ],


            'latest' => [

                'investments' => Investment::with('user')
                    ->latest()
                    ->limit(5)
                    ->get(),

                'deposits' => Deposit::with('user')
                    ->latest()
                    ->limit(5)
                    ->get(),

                'withdrawals' => Withdrawal::with('user')
                    ->latest()
                    ->limit(5)
                    ->get(),

            ],
            'charts' => [
                'monthly' => $this->monthlyStatistics()
            ],

        ];
    }


    public function monthlyStatistics()
    {
        $months = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = Carbon::now()
                ->subMonths($i);

            $months[] = [
                'month' => $date->format('Y-m'),

                'deposits' => Deposit::where(
                    'status',
                    'completed'
                )
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount'),


                'investments' => Investment::whereYear(
                    'created_at',
                    $date->year
                )
                ->whereMonth(
                    'created_at',
                    $date->month
                )
                ->sum('amount'),


                'withdrawals' => Withdrawal::where(
                    'status',
                    'completed'
                )
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount'),


                'profits' => Investment::whereYear(
                    'updated_at',
                    $date->year
                )
                ->whereMonth(
                    'updated_at',
                    $date->month
                )
                ->sum('earned'),

            ];
        }


        return $months;
    }
}
