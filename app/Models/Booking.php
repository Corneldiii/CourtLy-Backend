<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'slot_id', 'booking_code', 'status', 'total_price', 'service_fee', 'cancellation_reason', 'confirmed_at', 'cancelled_at'])]
class Booking extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function slot(): BelongsTo
    {
        return $this->belongsTo(Slot::class);
    }
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
