<?php

namespace App\Services;

use App\Models\BoostRequest;
use App\Models\LimitOption;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private PayheroService $payhero
    ) {}

    public function initiatePayment(array $data): array
    {
        $limitOption = LimitOption::where('id', $data['limit_option_id'])
            ->where('available', true)
            ->first();

        if (!$limitOption) {
            throw new \Exception('Selected limit option is not available');
        }

        $phoneNumber = $this->normalizePhone($data['phone_number']);
        $transactionRef = 'CB-' . strtoupper(Str::random(12));
        $idHash = hash('sha256', $data['id_number'] . config('app.key'));

        $user = User::firstOrCreate(
            ['phone_number' => $phoneNumber],
            ['id_number_hash' => $idHash]
        );

        if (!$user->id_number_hash) {
            $user->update(['id_number_hash' => $idHash]);
        }

        $transaction = PaymentTransaction::create([
            'transaction_reference' => $transactionRef,
            'user_id' => $user->id,
            'phone_number' => $phoneNumber,
            'limit_option_id' => $limitOption->id,
            'amount' => $limitOption->limit_amount,
            'fee_amount' => $limitOption->fee_amount,
            'status' => 'PENDING',
        ]);

        BoostRequest::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'requested_limit' => $limitOption->limit_amount,
            'limit_option_id' => $limitOption->id,
            'status' => 'PENDING',
        ]);

        $stkResult = $this->payhero->initiateSTKPush([
            'phone_number' => $phoneNumber,
            'amount' => $limitOption->fee_amount,
            'reference' => $transactionRef,
            'callback_url' => config('services.payhero.callback_url'),
        ]);

        if (!$stkResult['success']) {
            $transaction->update([
                'status' => 'FAILED',
                'result_description' => $stkResult['message'],
            ]);

            return ['success' => false, 'message' => $stkResult['message']];
        }

        $transaction->update([
            'checkout_request_id' => $stkResult['checkout_request_id'],
            'merchant_request_id' => $stkResult['merchant_request_id'],
        ]);

        return [
            'success' => true,
            'message' => 'STK Push initiated',
            'transaction_id' => $transaction->id,
            'transaction_reference' => $transactionRef,
            'checkout_request_id' => $stkResult['checkout_request_id'],
        ];
    }

    public function getTransactionStatus(string $transactionId): ?array
    {
        $transaction = PaymentTransaction::with(['limitOption', 'boostRequest'])
            ->find($transactionId);

        if (!$transaction) return null;

        return [
            'id' => $transaction->id,
            'transaction_reference' => $transaction->transaction_reference,
            'status' => $transaction->status,
            'amount' => $transaction->amount,
            'fee_amount' => $transaction->fee_amount,
            'mpesa_receipt_number' => $transaction->mpesa_receipt_number,
            'limit_amount' => $transaction->limitOption->limit_amount,
            'boost_status' => $transaction->boostRequest?->status,
            'created_at' => $transaction->created_at->toISOString(),
        ];
    }

    public function handleCallback(array $body): array
    {
        $parsed = $this->payhero->parseCallback($body);
        if (!$parsed) {
            return ['success' => false, 'message' => 'Invalid callback format'];
        }

        $transaction = PaymentTransaction::with('boostRequest')
            ->where('checkout_request_id', $parsed['checkout_request_id'])
            ->first();

        if (!$transaction) {
            return ['success' => false, 'message' => 'Transaction not found'];
        }

        if ($transaction->status !== 'PENDING') {
            return ['success' => true, 'message' => 'Already processed'];
        }

        $resultCode = $parsed['result_code'];
        
        if ($resultCode === 0) {
            $newStatus = 'SUCCESS';
            $boostStatus = 'COMPLETED';
        } elseif (in_array($resultCode, [1032, 1])) {
            $newStatus = 'CANCELLED';
            $boostStatus = 'REJECTED';
        } elseif ($resultCode === -1) {
            $newStatus = 'TIMEOUT';
            $boostStatus = 'PENDING';
        } else {
            $newStatus = 'FAILED';
            $boostStatus = 'REJECTED';
        }

        $transaction->update([
            'status' => $newStatus,
            'result_code' => (string) $resultCode,
            'result_description' => $parsed['result_desc'],
            'mpesa_receipt_number' => $parsed['mpesa_receipt_number'],
        ]);

        if ($transaction->boostRequest) {
            $transaction->boostRequest->update(['status' => $boostStatus]);
        }

        return ['success' => true, 'message' => 'Callback processed'];
    }

    private function normalizePhone(string $phone): string
    {
        $cleaned = preg_replace('/[^\d+]/', '', $phone);
        
        if (str_starts_with($cleaned, '+254')) {
            return substr($cleaned, 1);
        }
        if (str_starts_with($cleaned, '254')) {
            return $cleaned;
        }
        if (str_starts_with($cleaned, '0')) {
            return '254' . substr($cleaned, 1);
        }
        
        return '254' . $cleaned;
    }
}
