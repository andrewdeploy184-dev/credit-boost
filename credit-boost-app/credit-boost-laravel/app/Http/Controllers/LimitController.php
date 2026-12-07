<?php

namespace App\Http\Controllers;

use App\Models\LimitOption;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LimitController extends Controller
{
    public function index()
    {
        $limits = LimitOption::where('available', true)
            ->orderBy('sort_order')
            ->get(['id', 'limit_amount', 'fee_amount', 'popular', 'sort_order']);

        return Inertia::render('Home', [
            'limits' => $limits,
            'notification' => [
                'message' => '0724****3523 · Limit boosted to Ksh 21,000',
                'subtext' => 'Your previous boost is active',
            ],
        ]);
    }

    public function apiIndex()
    {
        $limits = LimitOption::where('available', true)
            ->orderBy('sort_order')
            ->get(['id', 'limit_amount', 'fee_amount', 'popular', 'sort_order']);

        return response()->json(['success' => true, 'data' => $limits]);
    }
}
