<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    /**
     * Get all beneficiaries for logged-in user.
     * Ordered by updated_at so the most recently paid recipient
     * always appears first (updated_at is touched on every transfer).
     */
    public function index(Request $request)
    {
        $beneficiaries = $request->user()
            ->beneficiaries()
            ->latest('updated_at')
            ->get();

        return response()->json($beneficiaries);
    }

    /**
     * Create a new beneficiary
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'beneficiary_name' => 'required|string|max:255',
            'account_number'   => 'required|string|max:20',
        ]);

        $beneficiary = Beneficiary::create([
            'user_id'          => $request->user()->id,
            'beneficiary_name' => $validated['beneficiary_name'],
            'account_number'   => $validated['account_number'],
        ]);

        return response()->json([
            'message'     => 'Beneficiary added successfully',
            'beneficiary' => $beneficiary,
        ], 201);
    }

    /**
     * Delete a beneficiary
     */
    public function destroy(Request $request, $id)
    {
        $beneficiary = Beneficiary::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $beneficiary->delete();

        return response()->json([
            'message' => 'Beneficiary deleted successfully',
        ]);
    }
}
