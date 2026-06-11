<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Register User
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'transaction_pin' => [
                'required',
                'confirmed',
                'digits:4'
            ],
        ]);

        DB::beginTransaction();

        try {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(
                    $validated['password']
                ),
                'transaction_pin' => Hash::make(
                    $validated['transaction_pin']
                ),
            ]);

            // Generate unique account number
            do {
                $accountNumber = (string) random_int(
                    1000000000,
                    9999999999
                );
            } while (
                Account::where(
                    'account_number',
                    $accountNumber
                )->exists()
            );

            Account::create([
                'user_id' => $user->id,
                'account_number' => $accountNumber,
                'account_name' => strtoupper(
                    $user->name
                ),
                'balance' => 0,
            ]);

            $token = $user
                ->createToken('payflow-token')
                ->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Registration successful',
                'user' => $user,
                'token' => $token,
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login User
     */
    public function login(LoginRequest $request)
    {
        if (
            !Auth::attempt([
                'email' => $request->email,
                'password' => $request->password,
            ])
        ) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = User::where(
            'email',
            $request->email
        )->first();

        $token = $user
            ->createToken('payflow-token')
            ->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Logout User
     */
    public function logout(Request $request)
    {
        $request
            ->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }

    /**
     * Get Authenticated User
     */
    public function me(Request $request)
    {
        return response()->json(
            $request->user()
        );
    }
}
