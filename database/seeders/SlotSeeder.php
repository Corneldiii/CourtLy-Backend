<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\Slot;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SlotSeeder extends Seeder
{
    public function run(): void
    {
        $courts = Court::with('venue')->get();

        // Generate slot untuk 14 hari ke depan mulai hari ini
        $startDate = Carbon::today();
        $days = 14;

        foreach ($courts as $court) {
            $openHour  = (int) substr($court->venue->open_time, 0, 2);
            $closeHour = (int) substr($court->venue->close_time, 0, 2);

            for ($d = 0; $d < $days; $d++) {
                $date = $startDate->copy()->addDays($d);

                for ($hour = $openHour; $hour < $closeHour; $hour++) {
                    $start = sprintf('%02d:00:00', $hour);
                    $end   = sprintf('%02d:00:00', $hour + 1);

                    // Simulasi beberapa slot sudah terisi secara acak
                    // Weekend lebih ramai (booked rate lebih tinggi)
                    $isWeekend = $date->isWeekend();
                    $bookedChance = $isWeekend ? 55 : 30;
                    $status = (rand(1, 100) <= $bookedChance) ? 'booked' : 'open';

                    // Slot malam (>=20) di hari kerja biasanya lebih sepi
                    if (!$isWeekend && $hour >= 20) {
                        $status = (rand(1, 100) <= 15) ? 'booked' : 'open';
                    }

                    Slot::create([
                        'court_id'   => $court->id,
                        'date'       => $date->toDateString(),
                        'start_time' => $start,
                        'end_time'   => $end,
                        'status'     => $status,
                    ]);
                }
            }
        }
    }
}