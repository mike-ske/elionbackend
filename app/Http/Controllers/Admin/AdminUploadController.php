<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UploadRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUploadController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(UploadRecord::latest()->paginate(30));
    }

    public function show(UploadRecord $uploadRecord): JsonResponse
    {
        return response()->json(['data' => $uploadRecord]);
    }

    public function approve(Request $request, UploadRecord $uploadRecord): JsonResponse
    {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $uploadRecord->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        return response()->json(['message' => 'Upload approved', 'data' => $uploadRecord]);
    }

    public function reject(Request $request, UploadRecord $uploadRecord): JsonResponse
    {
        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:2000'],
        ]);

        $uploadRecord->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'],
        ]);

        return response()->json(['message' => 'Upload rejected', 'data' => $uploadRecord]);
    }
}
