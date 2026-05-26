<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['booking_id', 'method', 'bank', 'amount', 'status', 'proof_image', 'paid_at'])]
class Payment extends Model
{
    public function booking(): BelongsTo
{
    return $this->belongsTo(Booking::class);
}
}
