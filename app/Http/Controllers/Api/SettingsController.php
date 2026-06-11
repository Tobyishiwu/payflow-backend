<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = $request->user();

        if (
            !Hash::check(
                $request->current_password,
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Current password is incorrect'
            ], 422);
        }

        $user->password = Hash::make(
            $request->new_password
        );

        $user->save();

        return response()->json([
            'message' => 'Password updated successfully'
        ]);
    }

    public function changePin(Request $request)
    {
        $request->validate([
            'current_pin' => 'required',
            'new_pin' => 'required|digits:4|confirmed',
        ]);

        $user = $request->user();

        if (
            !Hash::check(
                $request->current_pin,
                $user->transaction_pin
            )
        ) {
            return response()->json([
                'message' => 'Current PIN is incorrect'
            ], 422);
        }

        $user->transaction_pin =
            Hash::make(
                $request->new_pin
            );

        $user->save();

        return response()->json([
            'message' => 'Transaction PIN updated successfully'
        ]);
    }
}
