<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['owner_id','name','address','city','district','open_time','close_time','mapsLink','is_active','instant_booking','wa_notification'])]
class Venue extends Model
{
    //
}
