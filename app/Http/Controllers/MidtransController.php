<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;


class MidtransController extends Controller
{
    public function webhook(Request $requst)
    {
        $payload = $requst->all();

        $serverKey   = config('midtrans.server_key');
        $orderId     = $payload['order_id'];
        $statusCode  = $payload['status_code'];
        $grossAmount = $payload['gross_amount'];

        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $payload['signature_key']) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('booking_code', $orderId)->first();


        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $transactionStatus = $payload['transaction_status'];
        $paymentType       = $payload['payment_type'];

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $booking->update([
                'status'       => 'confirmed',
                'confirmed_at' => now(),
            ]);
            $bank = null;
            if ($payload['payment_type'] === 'bank_transfer') {
                $bank = $payload['va_numbers'][0]['bank'] ?? null;
            }

            Payment::where('booking_id', $booking->id)->update([
                'status'  => 'paid',
                'method'  => $payload['payment_type'] === 'qris' ? 'qris' : 'transfer',
                'bank'    => $bank,
                'paid_at' => now(),
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $booking->update([
                'status'       => 'cancelled',
                'cancelled_at' => now(),
            ]);

            Payment::where('booking_id', $booking->id)->update([
                'status' => 'refunded',
            ]);

            $booking->slot->update(['status' => 'open']);
        }

        Log::info('Midtrans webhook received', [
            'order_id' => $orderId,
            'status'   => $transactionStatus,
        ]);

        return response()->json(['message' => 'OK']);
    }
}
