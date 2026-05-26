<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['court_id', 'date', 'start_time', 'end_time', 'status'])]
class Slot extends Model
{
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}
