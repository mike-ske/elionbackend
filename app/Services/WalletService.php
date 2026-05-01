<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WalletService
{
    public function record(User $user, string $type, float $amount, string $description, ?Model $related = null, array $metadata = [], string $status = 'completed'): WalletTransaction
    {
        $balanceBefore = (float) $user->wallet_balance;
        $delta = round($amount, 2);
        $balanceAfter = round($balanceBefore + $delta, 2);

        $user->wallet_balance = $balanceAfter;
        $user->save();

        return WalletTransaction::create([
            'user_id' => $user->id,
            'reference' => $metadata['reference'] ?? $this->reference($type),
            'type' => $type,
            'category' => $metadata['category'] ?? null,
            'status' => $status,
            'amount' => abs($delta),
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $description,
            'related_type' => $related ? $related::class : ($metadata['related_type'] ?? null),
            'related_id' => $related?->getKey() ?? ($metadata['related_id'] ?? null),
            'metadata' => $metadata,
            'processed_at' => now(),
        ]);
    }

    public function debit(User $user, string $type, float $amount, string $description, ?Model $related = null, array $metadata = []): WalletTransaction
    {
        return $this->record($user, $type, -abs($amount), $description, $related, $metadata);
    }

    public function credit(User $user, string $type, float $amount, string $description, ?Model $related = null, array $metadata = []): WalletTransaction
    {
        return $this->record($user, $type, abs($amount), $description, $related, $metadata);
    }

    public function reference(string $prefix = 'TXN'): string
    {
        return strtoupper($prefix) . '-' . Str::upper(Str::random(10)) . '-' . now()->format('ymdHis');
    }
}