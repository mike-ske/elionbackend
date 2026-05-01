<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Signal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSignalController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Signal::query()->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $signal = Signal::create($request->all());

        return response()->json(['message' => 'Signal created.', 'data' => $signal], 201);
    }

    public function update(Request $request, Signal $signal): JsonResponse
    {
        $signal->update($request->all());

        return response()->json(['message' => 'Signal updated.', 'data' => $signal]);
    }

    public function destroy(Signal $signal): JsonResponse
    {
        $signal->delete();

        return response()->json(['message' => 'Signal deleted.']);
    }
}
