<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Notification;

class AdminAccountController extends Controller
{
    public function toggleStatus($id)
    {
        $account = Account::findOrFail($id);

        $account->status =
            $account->status === 'active'
                ? 'suspended'
                : 'active';

        $account->save();

        Notification::create([
            'user_id' => $account->user_id,

            'title' =>
                $account->status === 'active'
                    ? 'Account Activated'
                    : 'Account Restricted',

            'message' =>
                $account->status === 'active'
                    ? 'Your account has been restored and is now active.'
                    : 'Your account has been temporarily restricted. Please contact support.',

            'is_read' => false,
        ]);

        return response()->json([
            'message' => 'Status updated successfully',
            'status' => $account->status,
        ]);
    }
}
