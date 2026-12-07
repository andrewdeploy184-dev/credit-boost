<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentTransaction extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'transaction_reference',
        'user_id',
        'phone_number',
        'limit_option_id',
        'amount',
        'fee_amount',
        'mpesa_receipt_number',
        'merchant_request_id',
        'checkout_request_id',
        'status',
        'result_code',
        'result_description',
    ];

    protected $casts = [
        'amount' => 'integer',
        'fee_amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function limitOption(): BelongsTo
    {
        return $this->belongsTo(LimitOption::class);
    }

    public function boostRequest(): HasOne
    {
        return $this->hasOne(BoostRequest::class);
    }
}
