<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('accounts')
            ->latest()
            ->get();

        return response()->json($users);
    }

    public function show($id)
    {
        $user = User::with('accounts')
            ->findOrFail($id);

        return response()->json($user);
    }
}
