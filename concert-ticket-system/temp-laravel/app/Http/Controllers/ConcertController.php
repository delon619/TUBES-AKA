<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Seat;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    /**
     * Menampilkan semua konser
     */
    public function index()
    {
        $concerts = Concert::withCount(['seats', 'availableSeats', 'bookedSeats'])->get();
        return view('concerts.index', compact('concerts'));
    }

    /**
     * Menampilkan pemilihan kursi untuk sebuah konser
     */
    public function show($id)
    {
        $concert = Concert::with('seats')->findOrFail($id);
        
        // Organisir kursi berdasarkan baris
        $seatsByRow = $concert->seats->groupBy('row_label')->sortKeys();
        
        // Ukur waktu untuk menemukan kursi yang tersedia
        if ($concert->id == 1) {
            // Gunakan pendekatan iteratif untuk Konser 1
            $startTime = microtime(true);
            $availableSeats = $this->findAvailableSeatsIterative($concert->seats);
            $endTime = microtime(true);
            $searchMethod = 'Iteratif';
        } else {
            // Gunakan pendekatan rekursif untuk Konser 2
            $startTime = microtime(true);
            $availableSeats = $this->findAvailableSeatsRecursive($concert->seats->toArray());
            $endTime = microtime(true);
            $searchMethod = 'Rekursif';
        }
        
        $executionTime = ($endTime - $startTime) * 1000; // Konversi ke milidetik
        
        return view('concerts.show', compact('concert', 'seatsByRow', 'availableSeats', 'executionTime', 'searchMethod'));
    }

    /**
     * Pendekatan iteratif untuk menemukan kursi yang tersedia (untuk Konser 1)
     */
    private function findAvailableSeatsIterative($seats)
    {
        $availableSeats = [];
        
        foreach ($seats as $seat) {
            if (!$seat->is_booked) {
                $availableSeats[] = [
                    'id' => $seat->id,
                    'row_label' => $seat->row_label,
                    'seat_number' => $seat->seat_number,
                    'seat_code' => $seat->row_label . $seat->seat_number
                ];
            }
        }
        
        return $availableSeats;
    }

    /**
     * Pendekatan rekursif untuk menemukan kursi yang tersedia (untuk Konser 2)
     */
    private function findAvailableSeatsRecursive($seats, $index = 0, $availableSeats = [])
    {
        // Kasus dasar: jika sudah memeriksa semua kursi
        if ($index >= count($seats)) {
            return $availableSeats;
        }
        
        // Jika kursi saat ini tidak terpesan, tambahkan ke daftar kursi tersedia
        if (!$seats[$index]['is_booked']) {
            $availableSeats[] = [
                'id' => $seats[$index]['id'],
                'row_label' => $seats[$index]['row_label'],
                'seat_number' => $seats[$index]['seat_number'],
                'seat_code' => $seats[$index]['row_label'] . $seats[$index]['seat_number']
            ];
        }
        
        // Panggilan rekursif untuk kursi berikutnya
        return $this->findAvailableSeatsRecursive($seats, $index + 1, $availableSeats);
    }

    /**
     * Memesan sebuah kursi
     */
    public function bookSeat(Request $request, $concertId, $seatId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $seat = Seat::where('concert_id', $concertId)
                    ->where('id', $seatId)
                    ->where('is_booked', false)
                    ->firstOrFail();

        $seat->update([
            'is_booked' => true,
            'booked_by' => $request->name,
        ]);

        return redirect()->route('concerts.show', $concertId)
                        ->with('success', 'Kursi ' . $seat->seat_code . ' berhasil dipesan!');
    }
}
