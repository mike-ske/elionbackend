<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\GenericSystemNotification;
use App\Support\ReferenceGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()->with('roles');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kyc_status')) {
            $query->where('kyc_status', $request->kyc_status);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        return response()->json($query->latest()->paginate($request->get('per_page', 20)));
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'data' => $user->loadMissing('notifications')
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $user->update($request->only(['name', 'phone', 'country', 'status']));

        return response()->json(['message' => 'User updated.', 'data' => $user->fresh()]);
    }

    public function transactions(User $user): JsonResponse
    {
        return response()->json(
            $user->walletTransactions()
                ->latest()
                ->paginate(20)
        );
    }

    public function toggleStatus(Request $request, User $user): JsonResponse
    {
        $user->status = $user->status === 'active' ? 'suspended' : 'active';
        $user->save();

        return response()->json(['message' => "User account has been {$user->status}.", 'data' => $user]);
    }

    public function ban(User $user): JsonResponse
    {
        $user->status = 'banned';
        $user->save();
        $user->tokens()->delete(); // Force logout

        return response()->json(['message' => 'User has been permanently banned.']);
    }

    public function toggleVip(User $user): JsonResponse
    {
        $user->is_vip = !$user->is_vip;
        $user->save();

        return response()->json(['message' => $user->is_vip ? 'User marked as VIP.' : 'VIP status removed.']);
    }

    public function forceLogout(User $user): JsonResponse
    {
        $user->tokens()->delete();
        return response()->json(['message' => 'User sessions invalidated.']);
    }

    public function updateNotes(Request $request, User $user): JsonResponse
    {
        $request->validate(['notes' => 'required|string']);
        $user->admin_notes = $request->notes;
        $user->save();

        return response()->json(['message' => 'Admin notes updated.']);
    }

    public function exportCsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $users = User::all();
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=users_export.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function() use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Balance', 'Status', 'Country', 'Joined At']);
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->wallet_balance,
                    $user->status,
                    $user->country,
                    $user->created_at,
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    public function adjustWallet(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'type' => ['nullable', 'string'],
            'internal_note' => ['nullable', 'string', 'max:500'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $reason = $data['internal_note'] ?? $data['reason'] ?? 'Admin Adjustment';
        $user->increment('wallet_balance', $data['amount']);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'type' => 'admin_credit',
            'amount' => $data['amount'],
            'fee' => 0,
            'reference' => ReferenceGenerator::make('ADM'),
            'description' => "Admin Adjustment: {$reason}",
            'method' => 'admin',
            'status' => 'completed',
            'admin_note' => $reason,
            'processed_by' => auth()->id(),
        ]);

        $user->notify(new GenericSystemNotification(
            'Wallet Adjusted',
            "Your account balance has been adjusted by an administrator: {$reason}",
            ['amount' => $transaction->amount]
        ));

        return response()->json(['message' => 'Wallet adjusted successfully.', 'data' => $transaction]);
    }

    public function resetBalance(Request $request, User $user): JsonResponse
    {
        $data = $request->validate(['amount' => 'required|numeric|min:0']);
        
        $user->wallet_balance = $data['amount'];
        $user->save();

        return response()->json(['message' => 'Wallet balance reset successfully.', 'balance' => $user->wallet_balance]);
    }
}
