<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->only(['name', 'phone', 'country']));

        return response()->json(['message' => 'Profile updated.', 'user' => $user->fresh()]);
    }

    public function submitKyc(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_type' => ['required', 'string'],
            'id_front' => ['required', 'string'],
            'id_back' => ['nullable', 'string'],
            'selfie' => ['required', 'string'],
        ]);

        $kyc = KycVerification::updateOrCreate(
            ['user_id' => $request->user()->id],
            [...$data, 'status' => 'pending']
        );

        return response()->json(['message' => 'KYC submitted.', 'data' => $kyc], 201);
    }
}
