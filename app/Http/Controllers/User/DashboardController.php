<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyCoinTransaction;
use App\Services\LoyaltyWalletService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, LoyaltyWalletService $wallet): View
    {
        $user = $request->user();
        $coinBalance = $wallet->balance($user);
        $coinTransactions = LoyaltyCoinTransaction::query()
            ->where('user_id', $user->id)
            ->with('order')
            ->latest()
            ->paginate(10);

        return view('user.dashboard', compact('coinBalance', 'coinTransactions'));
    }
}
