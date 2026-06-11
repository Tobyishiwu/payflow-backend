<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FundingController extends Controller
{
    public function fund(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $account = $request->user()
            ->accounts()
            ->first();

        if (!$account) {
            return response()->json([
                'message' => 'Account not found',
            ], 404);
        }

        $account->increment(
            'balance',
            $request->amount
        );

        $account->refresh();

        return response()->json([
            'message' => 'Account funded successfully',
            'balance' => $account->balance,
        ]);
    }
}
