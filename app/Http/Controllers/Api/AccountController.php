<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Get all accounts for authenticated user.
     */
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->accounts
        );
    }

    /**
     * Get primary account balance.
     */
    public function balance(Request $request)
    {
        $account = $request->user()
            ->accounts()
            ->first();

        if (!$account) {
            return response()->json([
                'message' => 'Account not found',
            ], 404);
        }

        return response()->json([
            'account_number' => $account->account_number,
            'balance' => $account->balance,
            'currency' => $account->currency,
        ]);
    }

    /**
     * Get single account.
     */
    public function show(Request $request, $id)
    {
        $account = $request->user()
            ->accounts()
            ->findOrFail($id);

        return response()->json($account);
    }
}
