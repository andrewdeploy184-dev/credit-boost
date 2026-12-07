<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function initiate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_number' => 'required|string|regex:/^\d{7,8}$/',
            'phone_number' => 'required|string|min:10|max:13',
            'limit_option_id' => 'required|string|exists:limit_options,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $result = $this->paymentService->initiatePayment($request->all());

            if (!$result['success']) {
                return response()->json($result, 400);
            }

            return response()->json($result, 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function status(string $transactionId)
    {
        $status = $this->paymentService->getTransactionStatus($transactionId);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $status]);
    }

    public function callback(Request $request)
    {
        try {
            $this->paymentService->handleCallback($request->all());
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        } catch (\Exception $e) {
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error']);
        }
    }
}
