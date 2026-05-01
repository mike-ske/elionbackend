<?php

namespace App\Services;

use App\Models\CryptoDeposit;
use App\Models\User;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class NowPaymentsService
{
    public function createDeposit(User $user, float $amount, array $data = []): CryptoDeposit
    {
        $config = config('services.nowpayments');
        $baseUrl = rtrim($config['base_url'] ?? 'https://api.nowpayments.io/v1', '/');

        if (empty($config['api_key'])) {
            throw new RuntimeException('NOWPayments API key is not configured.');
        }

        $orderId = $data['order_id'] ?? ('TLI-' . Str::upper(Str::random(12)));

        $payload = [
            'price_amount' => round($amount, 2),
            'price_currency' => $data['price_currency'] ?? 'usd',
            'pay_currency' => $data['pay_currency'] ?? 'btc',
            'order_id' => $orderId,
            'order_description' => $data['order_description'] ?? 'Tesla Invest crypto deposit',
            'ipn_callback_url' => $data['ipn_callback_url'] ?? config('services.nowpayments.ipn_callback_url') ?? route('api.nowpayments.webhook'),
        ];

        $response = Http::withHeaders([
            'x-api-key' => $config['api_key'],
            'Accept' => 'application/json',
        ])
            ->timeout(60)
            ->post($baseUrl . '/payment', $payload);

        if (!$response->successful()) {
            throw new RuntimeException($response->json('message') ?? 'Unable to create NOWPayments payment.');
        }

        $result = $response->json();

        return CryptoDeposit::create([
            'user_id' => $user->id,
            'amount' => round($amount, 2),
            'price_currency' => $payload['price_currency'],
            'pay_currency' => $payload['pay_currency'],
            'payment_id' => $result['payment_id'] ?? null,
            'payment_status' => $result['payment_status'] ?? 'waiting',
            'pay_address' => $result['pay_address'] ?? null,
            'pay_amount' => $result['pay_amount'] ?? null,
            'pay_currency_rate' => $result['pay_currency_rate'] ?? null,
            'payment_url' => $result['payment_url'] ?? null,
            'order_id' => $orderId,
            'description' => $payload['order_description'],
            'ipn_callback_url' => $payload['ipn_callback_url'],
            'provider_payload' => $result,
            'status' => 'pending',
            'requested_at' => now(),
        ]);
    }

    public function verifyWebhookSignature(string $payload, ?string $signature): bool
    {
        $secret = config('services.nowpayments.ipn_secret');

        if (empty($secret) || empty($signature)) {
            return false;
        }

        $calculated = hash_hmac('sha512', $payload, $secret);

        return hash_equals($calculated, $signature);
    }

    /**
     * @throws RequestException
     */
    public function fetchPayment(string $paymentId): array
    {
        $config = config('services.nowpayments');
        $baseUrl = rtrim($config['base_url'] ?? 'https://api.nowpayments.io/v1', '/');

        $response = Http::withHeaders([
            'x-api-key' => $config['api_key'],
            'Accept' => 'application/json',
        ])->timeout(60)->get($baseUrl . '/payment/' . $paymentId);

        $response->throw();

        return $response->json();
    }
}
