<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id','name','address','city','district','open_time','close_time','mapsLink','is_active','instant_booking','wa_notification'])]
class Venue extends Model
{
    public function owner(): BelongsTo
{
    return $this->belongsTo(User::class, 'owner_id');
}
public function courts(): HasMany
{
    return $this->hasMany(Court::class);
}

}
