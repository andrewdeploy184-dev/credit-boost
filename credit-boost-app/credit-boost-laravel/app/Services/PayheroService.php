<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayheroService
{
    private string $apiKey;
    private string $apiSecret;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.payhero.api_key');
        $this->apiSecret = config('services.payhero.api_secret');
        $this->baseUrl = config('services.payhero.base_url');
    }

    public function initiateSTKPush(array $data): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':' . $this->apiSecret),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post("{$this->baseUrl}/payments/stk-push", [
                'phone_number' => $data['phone_number'],
                'amount' => $data['amount'],
                'reference' => $data['reference'],
                'callback_url' => $data['callback_url'],
            ]);

            $result = $response->json();

            if ($response->successful() && ($result['success'] ?? false)) {
                return [
                    'success' => true,
                    'checkout_request_id' => $result['checkout_request_id'] ?? null,
                    'merchant_request_id' => $result['merchant_request_id'] ?? null,
                    'message' => 'STK Push initiated successfully',
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Failed to initiate STK Push',
            ];
        } catch (\Exception $e) {
            Log::error('Payhero STK Push error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Payment service unavailable',
            ];
        }
    }

    public function parseCallback(array $body): ?array
    {
        try {
            $stk = $body['Body']['stkCallback'] ?? null;
            if (!$stk) return null;

            $metadata = $stk['CallbackMetadata']['Item'] ?? [];
            $getMeta = fn($name) => collect($metadata)->firstWhere('Name', $name)['Value'] ?? null;

            return [
                'checkout_request_id' => $stk['CheckoutRequestID'],
                'merchant_request_id' => $stk['MerchantRequestID'],
                'result_code' => $stk['ResultCode'],
                'result_desc' => $stk['ResultDesc'],
                'mpesa_receipt_number' => $getMeta('MpesaReceiptNumber'),
                'amount' => $getMeta('Amount'),
                'phone_number' => $getMeta('PhoneNumber'),
            ];
        } catch (\Exception $e) {
            Log::error('Failed to parse Payhero callback: ' . $e->getMessage());
            return null;
        }
    }
}
