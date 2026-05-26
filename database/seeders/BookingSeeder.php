<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Slot;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua slot yang statusnya booked untuk dijadikan booking
        $bookedSlots = Slot::where('status', 'booked')
            ->where('date', '>=', Carbon::today()->subDays(30)->toDateString())
            ->where('date', '<=', Carbon::today()->toDateString())
            ->inRandomOrder()
            ->limit(30) // bikin 30 data booking historis
            ->get();

        // user_id yang bisa booking (bukan owner) — sesuaikan dengan UserSeeder kamu
        // Asumsi user biasa mulai dari id 13 ke atas (12 owner + sisanya user)
        // Kita pakai range yang aman: ambil dari DB
        $userIds = \App\Models\User::where('role', 'user')->pluck('id')->toArray();

        if (empty($userIds)) {
            $this->command->warn('Tidak ada user dengan role "user". Booking seeder dilewati.');
            return;
        }

        $counter = 1;

        foreach ($bookedSlots as $slot) {
            $userId   = $userIds[array_rand($userIds)];
            $isNight  = (int) substr($slot->start_time, 0, 2) >= 18;
            $court    = $slot->court;
            $price    = $isNight ? $court->price_night : $court->price_per_hour;
            $fee      = 2000;
            $total    = $price + $fee;

            // Tentukan status booking
            // Slot sudah booked → booking confirmed atau sebagian pending
            $bookingStatus = (rand(1, 10) <= 8) ? 'confirmed' : 'pending';

            // Buat kode booking unik: FTB-XXXX
            $code = 'FTB-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
            $counter++;

            $confirmedAt = $bookingStatus === 'confirmed'
                ? Carbon::parse($slot->date . ' ' . $slot->start_time)->subHours(rand(1, 12))
                : null;

            $booking = Booking::create([
                'user_id'      => $userId,
                'slot_id'      => $slot->id,
                'booking_code' => $code,
                'status'       => $bookingStatus,
                'total_price'  => $price,
                'service_fee'  => $fee,
                'confirmed_at' => $confirmedAt,
                'created_at'   => Carbon::parse($slot->date)->subDays(rand(1, 5)),
            ]);

            // Buat payment untuk setiap booking
            $methods      = ['transfer', 'transfer', 'transfer', 'qris']; // transfer lebih umum
            $banks        = ['BCA', 'BNI', 'Mandiri', 'BRI', null];
            $method       = $methods[array_rand($methods)];
            $bank         = $method === 'transfer' ? $banks[array_rand($banks)] : null;
            $paymentStatus = $bookingStatus === 'confirmed' ? 'paid' : 'pending';
            $paidAt       = $paymentStatus === 'paid'
                ? Carbon::parse($slot->date . ' ' . $slot->start_time)->subHours(rand(2, 24))
                : null;

            Payment::create([
                'booking_id' => $booking->id,
                'method'     => $method,
                'bank'       => $bank,
                'amount'     => $total,
                'status'     => $paymentStatus,
                'paid_at'    => $paidAt,
                'created_at' => $booking->created_at,
            ]);
        }

        // Tambah beberapa booking hari ini buat testing dashboard owner
        $todaySlots = Slot::where('status', 'booked')
            ->whereDate('date', Carbon::today())
            ->limit(5)
            ->get();

        foreach ($todaySlots as $slot) {
            $userId  = $userIds[array_rand($userIds)];
            $isNight = (int) substr($slot->start_time, 0, 2) >= 18;
            $court   = $slot->court;
            $price   = $isNight ? $court->price_night : $court->price_per_hour;
            $fee     = 2000;
            $total   = $price + $fee;
            $code    = 'FTB-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
            $counter++;

            $statuses = ['confirmed', 'confirmed', 'pending', 'confirmed', 'pending'];
            $status   = $statuses[array_rand($statuses)];

            $booking = Booking::create([
                'user_id'      => $userId,
                'slot_id'      => $slot->id,
                'booking_code' => $code,
                'status'       => $status,
                'total_price'  => $price,
                'service_fee'  => $fee,
                'confirmed_at' => $status === 'confirmed' ? Carbon::now()->subHours(rand(1, 3)) : null,
                'created_at'   => Carbon::now()->subHours(rand(1, 6)),
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'method'     => rand(0, 1) ? 'transfer' : 'qris',
                'bank'       => rand(0, 1) ? 'BCA' : null,
                'amount'     => $total,
                'status'     => $status === 'confirmed' ? 'paid' : 'pending',
                'paid_at'    => $status === 'confirmed' ? Carbon::now()->subHours(rand(1, 4)) : null,
                'created_at' => $booking->created_at,
            ]);
        }

        $this->command->info("Booking seeder selesai: {$counter} booking dibuat.");
    }
}