<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UploadRecord;
use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UploadController extends Controller
{
    public function __construct(protected CloudinaryService $cloudinaryService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->uploads()->latest()->paginate(20)
        );
    }

    public function show(Request $request, UploadRecord $uploadRecord): JsonResponse
    {
        abort_unless($uploadRecord->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $uploadRecord,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:20480'],
            'type' => ['required', 'string', 'max:50'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $upload = $this->cloudinaryService->upload(
            $validated['file'],
            'teslainvest/' . $request->user()->id . '/' . $validated['type']
        );

        $record = $request->user()->uploads()->create([
            'type' => $validated['type'],
            'category' => $validated['category'] ?? 'general',
            'provider' => $upload['provider'],
            'public_id' => $upload['public_id'],
            'path' => $upload['public_id'],
            'url' => $upload['secure_url'] ?? $upload['url'],
            'mime_type' => $validated['file']->getClientMimeType(),
            'size' => $upload['bytes'] ?? $validated['file']->getSize(),
            'status' => 'pending',
            'metadata' => $upload['raw'] ?? [],
        ]);

        if (in_array($validated['type'], ['profile', 'profile_photo', 'avatar'], true)) {
            $request->user()->update(['avatar_url' => $record->url]);
        }

        return response()->json([
            'message' => 'File uploaded successfully.',
            'data' => $record,
        ], Response::HTTP_CREATED);
    }

    public function destroy(Request $request, UploadRecord $uploadRecord): JsonResponse
    {
        abort_unless($uploadRecord->user_id === $request->user()->id, 403);
        $uploadRecord->delete();

        return response()->json([
            'message' => 'Upload deleted successfully.',
        ]);
    }
}