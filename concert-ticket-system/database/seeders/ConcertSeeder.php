<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Concert;
use App\Models\Seat;

class ConcertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Concert 1
        $concert1 = Concert::create([
            'name' => 'Hotplay 2050',
            'artist' => 'Ryan',
            'date' => '2050-12-25',
            'time' => '19:00',
            'venue' => 'Telkom University Surabaya',
            'total_rows' => 10,
            'seats_per_row' => 10,
        ]);

        // Create Concert 2
        $concert2 = Concert::create([
            'name' => 'Whitepink 2050',
            'artist' => 'Putri',
            'date' => '2050-12-30',
            'time' => '20:00',
            'venue' => 'SWK',
            'total_rows' => 10,
            'seats_per_row' => 10,
        ]);

        // Create seats for both concerts
        $this->createSeats($concert1);
        $this->createSeats($concert2);
    }

    private function createSeats($concert)
    {
        $rows = range('A', 'J'); // A to J (10 rows)
        $totalSeats = $concert->total_rows * $concert->seats_per_row;
        $seatsToBook = (int)($totalSeats * 0.5); // 50% will be booked
        
        $allSeats = [];

        // Create all seats
        foreach ($rows as $index => $row) {
            for ($seatNum = 1; $seatNum <= $concert->seats_per_row; $seatNum++) {
                $allSeats[] = [
                    'concert_id' => $concert->id,
                    'row_label' => $row,
                    'seat_number' => $seatNum,
                    'is_booked' => false,
                    'booked_by' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Randomly book 50% of seats
        $indicesToBook = array_rand($allSeats, $seatsToBook);
        if (!is_array($indicesToBook)) {
            $indicesToBook = [$indicesToBook];
        }

        foreach ($indicesToBook as $index) {
            $allSeats[$index]['is_booked'] = true;
            $allSeats[$index]['booked_by'] = 'System (Dummy Data)';
        }

        // Insert all seats
        Seat::insert($allSeats);
    }
}
