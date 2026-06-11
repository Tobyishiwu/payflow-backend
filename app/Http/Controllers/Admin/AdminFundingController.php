<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\Notification;

use Illuminate\Support\Facades\DB;

class AdminFundingController extends Controller
{
    public function fund(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $account = Account::findOrFail(
                $request->account_id
            );

            $account->increment(
                'balance',
                $request->amount
            );

            Transaction::create([
                'reference' =>
                    'ADM-' .
                    strtoupper(
                        uniqid()
                    ),

                'sender_account_id' => null,

                'receiver_account_id' =>
                    $account->id,

                'amount' =>
                    $request->amount,

                'fee' => 0,

                'type' =>
                    'deposit',

                'status' =>
                    'completed',

                'description' =>
                    $request->description ??
                    'Admin Funding',
            ]);

            Notification::create([
                'user_id' =>
                    $account->user_id,

                'title' =>
                    'Account Funded',

                'message' =>
                    'Your account has been credited with ₦' .
                    number_format(
                        $request->amount
                    ),

                'is_read' => false,
            ]);

            DB::commit();

            return response()->json([
                'message' =>
                    'Account funded successfully'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' =>
                    'Funding failed',
                'error' =>
                    $e->getMessage()
            ], 500);

        }
    }
}
