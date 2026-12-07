<?php

namespace App\Http\Controllers;

use App\Models\BoostRequest;
use App\Models\LimitOption;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_transactions' => PaymentTransaction::count(),
                'successful_payments' => PaymentTransaction::where('status', 'SUCCESS')->count(),
                'failed_payments' => PaymentTransaction::where('status', 'FAILED')->count(),
                'pending_payments' => PaymentTransaction::where('status', 'PENDING')->count(),
                'total_amount_collected' => PaymentTransaction::where('status', 'SUCCESS')->sum('amount'),
                'total_boost_requests' => BoostRequest::count(),
            ],
        ]);
    }

    public function limits()
    {
        return response()->json([
            'success' => true,
            'data' => LimitOption::orderBy('sort_order')->get(),
        ]);
    }

    public function createLimit(Request $request)
    {
        $validated = $request->validate([
            'limit_amount' => 'required|integer|min:1',
            'fee_amount' => 'required|integer|min:1',
            'popular' => 'boolean',
            'available' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $limit = LimitOption::create($validated);
        return response()->json(['success' => true, 'data' => $limit], 201);
    }

    public function transactions(Request $request)
    {
        $query = PaymentTransaction::with('limitOption');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('limit', 20));

        return response()->json(['success' => true, 'data' => $transactions]);
    }
}
