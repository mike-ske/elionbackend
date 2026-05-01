<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBankDetailController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(BankDetail::query()->latest()->get());
    }

    public function show(): JsonResponse
    {
        return response()->json([
            'data' => BankDetail::query()->where('active', true)->first(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->normalizeBankPayload($request->all());

        $data = validator($data, [
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
            'account_number' => 'required|string',
            'routing_number' => 'nullable|string',
            'iban' => 'nullable|string',
            'swift' => 'nullable|string',
            'bank_address' => 'nullable|string',
            'currency' => 'nullable|string|max:10',
            'country' => 'nullable|string',
            'active' => 'nullable|boolean',
        ])->validate();

        $bd = DB::transaction(function () use ($data) {
            if (!empty($data['active'])) {
                BankDetail::query()->where('active', true)->update(['active' => false]);
            }

            return BankDetail::create($data);
        });

        return response()->json(['message' => 'Bank detail created', 'data' => $bd], 201);
    }

    public function update(Request $request, ?BankDetail $bankDetail = null): JsonResponse
    {
        $data = $this->normalizeBankPayload($request->all());
        if ($bankDetail) {
            $data['id'] = $bankDetail->id;
        }

        $data = validator($data, [
            'id' => 'required|integer|exists:bank_details,id',
            'bank_name' => 'nullable|string',
            'account_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'routing_number' => 'nullable|string',
            'iban' => 'nullable|string',
            'swift' => 'nullable|string',
            'bank_address' => 'nullable|string',
            'currency' => 'nullable|string|max:10',
            'country' => 'nullable|string',
            'active' => 'nullable|boolean',
        ])->validate();

        $bd = DB::transaction(function () use ($data) {
            $bd = BankDetail::findOrFail($data['id']);

            if (array_key_exists('active', $data) && $data['active']) {
                BankDetail::query()->where('active', true)->where('id', '!=', $bd->id)->update(['active' => false]);
            }

            $bd->update($data);
            return $bd;
        });

        return response()->json(['message' => 'Bank detail updated', 'data' => $bd]);
    }

    protected function normalizeBankPayload(array $data): array
    {
        if (array_key_exists('swift_code', $data) && !array_key_exists('swift', $data)) {
            $data['swift'] = $data['swift_code'];
        }

        if (array_key_exists('is_active', $data) && !array_key_exists('active', $data)) {
            $data['active'] = $data['is_active'];
        }

        unset($data['swift_code'], $data['is_active']);

        return $data;
    }

    public function destroy(BankDetail $bankDetail): JsonResponse
    {
        $bankDetail->delete();

        return response()->json(['message' => 'Bank detail deleted']);
    }

    public function activate(BankDetail $bankDetail): JsonResponse
    {
        DB::transaction(function () use ($bankDetail) {
            BankDetail::query()->where('active', true)->update(['active' => false]);
            $bankDetail->update(['active' => true]);
        });

        return response()->json(['message' => 'Bank detail activated', 'data' => $bankDetail->fresh()]);
    }
}
