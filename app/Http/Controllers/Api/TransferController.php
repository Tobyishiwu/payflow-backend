<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransferRequest;
use App\Models\Account;
use App\Models\Beneficiary;
use App\Models\Notification;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    /**
     * Transfer money between accounts
     */
    public function store(TransferRequest $request)
    {
        $senderAccount = $request->user()
            ->accounts()
            ->first();

        if (!$senderAccount) {
            return response()->json([
                'message' => 'Sender account not found.'
            ], 404);
        }

        if (
            $senderAccount->status === 'suspended' ||
            $senderAccount->status === 'closed'
        ) {
            return response()->json([
                'message' => 'Your account has been restricted. Please contact support for assistance.'
            ], 403);
        }

        if (!Hash::check($request->transaction_pin, $request->user()->transaction_pin)) {
            return response()->json([
                'message' => 'Invalid transaction PIN.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $senderAccount = Account::where('id', $senderAccount->id)
                ->lockForUpdate()
                ->first();

            $receiverAccount = Account::where('account_number', $request->receiver_account_number)
                ->lockForUpdate()
                ->first();

            if (!$receiverAccount) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Receiver account not found.'
                ], 404);
            }

            if ($senderAccount->account_number === $receiverAccount->account_number) {
                DB::rollBack();
                return response()->json([
                    'message' => 'You cannot transfer to your own account.'
                ], 422);
            }

            if ($senderAccount->balance < $request->amount) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Insufficient balance.'
                ], 422);
            }

            $senderAccount->decrement('balance', $request->amount);
            $receiverAccount->increment('balance', $request->amount);

            $transaction = Transaction::create([
                'reference'          => 'PF-' . Str::upper(Str::random(12)),
                'sender_account_id'  => $senderAccount->id,
                'receiver_account_id'=> $receiverAccount->id,
                'amount'             => $request->amount,
                'fee'                => 0,
                'type'               => 'transfer',
                'status'             => 'completed',
                'description'        => $request->description,
            ]);

            $beneficiaryName = $receiverAccount->user
                ? $receiverAccount->user->name
                : 'PayFlow User';

            // updateOrCreate ensures the record exists.
            // touch() updates updated_at so ->latest('updated_at') always
            // puts the most recently paid recipient at the top.
            $beneficiary = Beneficiary::updateOrCreate(
                [
                    'user_id'        => $request->user()->id,
                    'account_number' => $receiverAccount->account_number,
                ],
                [
                    'beneficiary_name' => $beneficiaryName,
                ]
            );

            // Always touch so repeated transfers refresh the timestamp
            $beneficiary->touch();

            Notification::create([
                'user_id' => $senderAccount->user_id,
                'title'   => 'Transfer Successful',
                'message' => 'You sent ₦' . number_format($request->amount, 2) . ' to ' . $beneficiaryName,
                'is_read' => false,
            ]);

            Notification::create([
                'user_id' => $receiverAccount->user_id,
                'title'   => 'Money Received',
                'message' => 'You received ₦' . number_format($request->amount, 2) . ' from ' .
                    ($senderAccount->user ? $senderAccount->user->name : 'Sender'),
                'is_read' => false,
            ]);

            DB::commit();

            $senderAccount->refresh();

            return response()->json([
                'message'     => 'Transfer successful',
                'balance'     => $senderAccount->balance,
                'transaction' => $transaction,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Transfer failed'
            ], 500);
        }
    }
}
