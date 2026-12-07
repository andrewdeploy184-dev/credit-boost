<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LimitOption extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'limit_amount',
        'fee_amount',
        'popular',
        'available',
        'sort_order',
    ];

    protected $casts = [
        'limit_amount' => 'integer',
        'fee_amount' => 'integer',
        'popular' => 'boolean',
        'available' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function boostRequests(): HasMany
    {
        return $this->hasMany(BoostRequest::class);
    }
}
