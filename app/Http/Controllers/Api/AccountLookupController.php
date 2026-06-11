<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;

class AccountLookupController extends Controller
{
    public function lookup($accountNumber)
    {
        $account = Account::with('user')
            ->where(
                'account_number',
                $accountNumber
            )
            ->first();

        if (!$account) {
            return response()->json([
                'message' =>
                    'Account not found'
            ], 404);
        }

        return response()->json([
            'account_number' =>
                $account->account_number,

            'account_name' =>
                $account->user->name,
        ]);
    }
}
