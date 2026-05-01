<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BankDetail;
use Illuminate\Http\JsonResponse;

class BankDetailController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'data' => BankDetail::query()->where('active', true)->first(),
        ]);
    }
}