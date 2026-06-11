<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $account = $request->user()
            ->accounts()
            ->first();

        if (!$account) {
            return response()->json([
                'message' => 'Account not found'
            ], 404);
        }

        $transactions = Transaction::where(
                'sender_account_id',
                $account->id
            )
            ->orWhere(
                'receiver_account_id',
                $account->id
            )
            ->latest()
            ->get();

        return response()->json([
            'account_id' => $account->id,
            'transactions' => $transactions,
        ]);
    }
}
