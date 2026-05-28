<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Slot;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // GET /api/bookingCode
    public function getCode()
    {
        $count = Booking::count();
        return response()->json($count);
    }

    // POST /api/booking/store
    public function store(Request $request)
    {
        // Cek slot masih open
        $slot = Slot::findOrFail($request->slot_id);

        if ($slot->status !== 'open') {
            return response()->json([
                'message' => 'Slot sudah tidak tersedia.'
            ], 409);
        }

        // Generate kode booking
        $count = Booking::count() + 1;
        $code  = 'FTB-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // Buat booking
        $booking = Booking::create([
            'user_id'      => auth()->id(),
            'slot_id'      => $request->slot_id,
            'booking_code' => $code,
            'status'       => 'pending',
            'total_price'  => $request->total_price,
            'service_fee'  => 2000,
        ]);

        // Update slot jadi booked
        $slot->update(['status' => 'booked']);

        // Buat payment awal pending
        Payment::create([
            'booking_id' => $booking->id,
            'method'     => 'transfer',
            'amount'     => $request->total_price + 2000,
            'status'     => 'pending',
        ]);

        // Generate Midtrans snap token
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;

        $snapToken = \Midtrans\Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $code,
                'gross_amount' => $request->total_price + 2000,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
                'phone'      => auth()->user()->phone,
            ],
        ]);

        return response()->json([
            'booking_code' => $code,
            'booking_id'   => $booking->id,
            'snap_token'   => $snapToken,
        ]);
    }

    // GET /api/booking/my — daftar booking milik user yang login
    public function myBookings()
    {
        $bookings = Booking::with([
                'slot.court.venue', // relasi berantai
                'payment',
            ])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($booking) {
                $slot  = $booking->slot;
                $court = $slot?->court;
                $venue = $court?->venue;

                return [
                    'id'           => $booking->id,
                    'booking_code' => $booking->booking_code,
                    'status'       => $booking->status,
                    'total_price'  => $booking->total_price,
                    'service_fee'  => $booking->service_fee,
                    'confirmed_at' => $booking->confirmed_at,
                    'created_at'   => $booking->created_at,
                    'slot'         => [
                        'date'       => $slot?->date,
                        'start_time' => $slot?->start_time,
                        'end_time'   => $slot?->end_time,
                    ],
                    'court' => [
                        'name'       => $court?->name,
                        'sport_type' => $court?->sport_type,
                    ],
                    'venue' => [
                        'id'      => $venue?->id,
                        'name'    => $venue?->name,
                        'address' => $venue?->address,
                        'city'    => $venue?->city,
                    ],
                    'payment' => [
                        'method'  => $booking->payment?->method,
                        'bank'    => $booking->payment?->bank,
                        'status'  => $booking->payment?->status,
                        'paid_at' => $booking->payment?->paid_at,
                    ],
                ];
            });

        return response()->json($bookings);
    }

    // GET /api/booking/{code} — detail satu booking
    public function show(string $code)
    {
        $booking = Booking::with(['slot.court.venue', 'payment'])
            ->where('booking_code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $slot  = $booking->slot;
        $court = $slot?->court;
        $venue = $court?->venue;

        return response()->json([
            'id'                  => $booking->id,
            'booking_code'        => $booking->booking_code,
            'status'              => $booking->status,
            'total_price'         => $booking->total_price,
            'service_fee'         => $booking->service_fee,
            'cancellation_reason' => $booking->cancellation_reason,
            'confirmed_at'        => $booking->confirmed_at,
            'cancelled_at'        => $booking->cancelled_at,
            'created_at'          => $booking->created_at,
            'slot' => [
                'date'       => $slot?->date,
                'start_time' => $slot?->start_time,
                'end_time'   => $slot?->end_time,
            ],
            'court' => [
                'name'       => $court?->name,
                'sport_type' => $court?->sport_type,
            ],
            'venue' => [
                'id'       => $venue?->id,
                'name'     => $venue?->name,
                'address'  => $venue?->address,
                'city'     => $venue?->city,
                'district' => $venue?->district,
                'mapsLink' => $venue?->mapsLink,
            ],
            'payment' => [
                'method'  => $booking->payment?->method,
                'bank'    => $booking->payment?->bank,
                'amount'  => $booking->payment?->amount,
                'status'  => $booking->payment?->status,
                'paid_at' => $booking->payment?->paid_at,
            ],
        ]);
    }

    public function cancel(Request $request, string $code)
    {
        $booking = Booking::where('booking_code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking yang sudah dikonfirmasi tidak dapat dibatalkan.'
            ], 422);
        }

        // Kembalikan slot jadi open
        Slot::where('id', $booking->slot_id)
            ->update(['status' => 'open']);

        $booking->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $request->reason ?? 'Dibatalkan oleh user',
            'cancelled_at'        => now(),
        ]);

        Payment::where('booking_id', $booking->id)
            ->update(['status' => 'refunded']);

        return response()->json(['message' => 'Booking berhasil dibatalkan.']);
    }
}