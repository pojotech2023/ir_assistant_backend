<?php

namespace App\Services;

use App\Models\Subscription;

class SenangPayService
{
    private string $merchantId;

    private string $secretKey;

    private bool $sandbox;

    public function __construct()
    {
        $this->merchantId = (string) config('services.senangpay.merchant_id');
        $this->secretKey = (string) config('services.senangpay.secret_key');
        $this->sandbox = (bool) config('services.senangpay.sandbox');
    }

    public function createBillUrl(Subscription $subscription): string
    {
        $subscription->loadMissing(['user', 'plan']);

        $detail = $subscription->plan->name.' - '.ucfirst($subscription->plan->billing_period);
        $amount = number_format((float) $subscription->plan->price, 2, '.', '');
        $orderId = $subscription->order_id;

        $hash = hash_hmac('sha256', $this->secretKey.$detail.$amount.$orderId, $this->secretKey);

        $params = http_build_query([
            'detail' => $detail,
            'amount' => $amount,
            'order_id' => $orderId,
            'name' => $subscription->user->name,
            'email' => $subscription->user->email,
            'phone' => '',
            'hash' => $hash,
        ]);

        return $this->baseUrl().'/'.$this->merchantId.'?'.$params;
    }

    public function verifyCallback(array $payload): bool
    {
        $statusId = $payload['status_id'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $msg = $payload['msg'] ?? '';
        $transactionId = $payload['transaction_id'] ?? '';
        $hash = $payload['hash'] ?? '';

        $expected = hash_hmac('sha256', $this->secretKey.$statusId.$orderId.$msg.$transactionId, $this->secretKey);

        return hash_equals($expected, (string) $hash);
    }

    private function baseUrl(): string
    {
        return $this->sandbox
            ? 'https://sandbox.senangpay.my/payment'
            : 'https://app.senangpay.my/payment';
    }
}
