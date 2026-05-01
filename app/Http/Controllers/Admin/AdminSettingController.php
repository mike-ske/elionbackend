<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminSettingController extends Controller
{
    public function index(): JsonResponse
    {
        // Fetches from a 'settings' table or config cache
        $settings = Cache::get('platform_settings', [
            'site_name' => 'FusionCapital',
            'maintenance_mode' => false,
            'min_deposit' => 100,
            'min_withdrawal' => 50,
            'trading_enabled' => true,
            'registration_enabled' => true,
        ]);

        return response()->json(['data' => $settings]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'site_name' => 'string',
            'maintenance_mode' => 'boolean',
            'min_deposit' => 'numeric',
            'min_withdrawal' => 'numeric',
            'trading_enabled' => 'boolean',
        ]);

        Cache::forever('platform_settings', array_merge(Cache::get('platform_settings', []), $data));

        return response()->json(['message' => 'Settings updated successfully.']);
    }
}