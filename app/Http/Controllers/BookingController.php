<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function getCode()
    {
        $count = Booking::count();

        return response()->json($count);
    }

    public function store(Request $request)
    {
        $count = Booking::count() + 1;
        $code  = 'FTB-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $booking = Booking::create([
            'user_id'      => 1,
            'slot_id'      => $request->slot_id,
            'booking_code' => $code,
            'status'       => 'pending',
            'total_price'  => $request->total_price,
            'service_fee'  => 2000,
        ]);

        // Update status slot jadi booked
        \App\Models\Slot::where('id', $request->slot_id)
            ->update(['status' => 'booked']);

        // Buat payment awal (pending)
        \App\Models\Payment::create([
            'booking_id' => $booking->id,
            'method'     => 'transfer',
            'amount'     => $request->total_price + 2000,
            'status'     => 'pending',
        ]);

        // install dulu: composer require midtrans/midtrans-php
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized  = true;

        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $code,
                'gross_amount' => $request->total_price + 2000,
            ],
        ]);

        return response()->json([
            'booking_code' => $code,
            'booking_id'   => $booking->id,
            'snap_token'   => $snapToken,
        ]);
    }
}
