<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoostRequest extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'requested_limit',
        'limit_option_id',
        'status',
    ];

    protected $casts = [
        'requested_limit' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class);
    }

    public function limitOption(): BelongsTo
    {
        return $this->belongsTo(LimitOption::class);
    }
}
