<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAccountController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::role(['admin', 'superadmin', 'moderator'])->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,moderator',
        ]);

        $admin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => 'active'
        ]);

        $admin->assignRole($data['role']);

        return response()->json(['message' => 'Admin account created.', 'data' => $admin], 201);
    }

    public function destroy(User $admin): JsonResponse
    {
        if ($admin->hasRole('superadmin')) {
            return response()->json(['message' => 'Cannot delete a superadmin.'], 403);
        }

        $admin->delete();
        return response()->json(['message' => 'Admin account deleted.']);
    }
}