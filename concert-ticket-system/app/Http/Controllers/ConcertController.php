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
        
        // Konversi kursi ke struktur array 2 dimensi [baris][kolom]
        $seatsArray2D = $this->convertToArray2D($concert);
        
        // Organisir kursi berdasarkan baris (untuk tampilan)
        $seatsByRow = $concert->seats->groupBy('row_label')->sortKeys();
        
        // Ukur waktu untuk menemukan kursi yang tersedia
        if ($concert->id == 1) {
            // Gunakan pendekatan iteratif untuk Konser 1
            $startTime = microtime(true);
            $availableSeats = $this->findAvailableSeatsIterative($seatsArray2D);
            $endTime = microtime(true);
            $searchMethod = 'Iteratif';
        } else {
            // Gunakan pendekatan rekursif untuk Konser 2
            $startTime = microtime(true);
            $availableSeats = $this->findAvailableSeatsRecursive($seatsArray2D);
            $endTime = microtime(true);
            $searchMethod = 'Rekursif';
        }
        
        $executionTime = ($endTime - $startTime) * 1000; // Konversi ke milidetik
        
        return view('concerts.show', compact('concert', 'seatsByRow', 'availableSeats', 'executionTime', 'searchMethod', 'seatsArray2D'));
    }
    
    /**
     * Konversi data kursi dari database ke struktur array 2 dimensi
     * Array 2D berbentuk: $seats[row_index][seat_index]
     */
    private function convertToArray2D($concert)
    {
        $seatsArray2D = [];
        $rowLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        
        // Iterasi setiap baris
        for ($row = 0; $row < $concert->total_rows; $row++) {
            $rowLabel = $rowLabels[$row];
            $seatsArray2D[$row] = [];
            
            // Iterasi setiap kursi dalam baris
            for ($seat = 1; $seat <= $concert->seats_per_row; $seat++) {
                // Cari kursi dari database
                $seatData = $concert->seats->first(function($s) use ($rowLabel, $seat) {
                    return $s->row_label === $rowLabel && $s->seat_number == $seat;
                });
                
                if ($seatData) {
                    $seatsArray2D[$row][$seat - 1] = [
                        'id' => $seatData->id,
                        'row_label' => $seatData->row_label,
                        'seat_number' => $seatData->seat_number,
                        'is_booked' => $seatData->is_booked,
                        'booked_by' => $seatData->booked_by,
                        'seat_code' => $seatData->row_label . $seatData->seat_number
                    ];
                }
            }
        }
        
        return $seatsArray2D;
    }

    /**
     * Pendekatan iteratif untuk menemukan kursi yang tersedia (untuk Konser 1)
     * Menggunakan struktur array 2 dimensi: $seatsArray2D[baris][kolom]
     */
    private function findAvailableSeatsIterative($seatsArray2D)
    {
        $availableSeats = [];
        
        // Iterasi melalui setiap baris (dimensi pertama)
        for ($row = 0; $row < count($seatsArray2D); $row++) {
            // Iterasi melalui setiap kolom/kursi dalam baris (dimensi kedua)
            for ($col = 0; $col < count($seatsArray2D[$row]); $col++) {
                $seat = $seatsArray2D[$row][$col];
                
                // Cek apakah kursi tersedia (tidak dipesan)
                if (!$seat['is_booked']) {
                    $availableSeats[] = [
                        'id' => $seat['id'],
                        'row_label' => $seat['row_label'],
                        'seat_number' => $seat['seat_number'],
                        'seat_code' => $seat['seat_code'],
                        'row_index' => $row,
                        'col_index' => $col
                    ];
                }
            }
        }
        
        return $availableSeats;
    }

    /**
     * Pendekatan rekursif untuk menemukan kursi yang tersedia (untuk Konser 2)
     * Menggunakan struktur array 2 dimensi: $seatsArray2D[baris][kolom]
     */
    private function findAvailableSeatsRecursive($seatsArray2D, $row = 0, $col = 0, $availableSeats = [])
    {
        // Kasus dasar: jika sudah memeriksa semua baris
        if ($row >= count($seatsArray2D)) {
            return $availableSeats;
        }
        
        // Kasus dasar: jika sudah memeriksa semua kolom di baris ini, lanjut ke baris berikutnya
        if ($col >= count($seatsArray2D[$row])) {
            return $this->findAvailableSeatsRecursive($seatsArray2D, $row + 1, 0, $availableSeats);
        }
        
        $seat = $seatsArray2D[$row][$col];
        
        // Jika kursi saat ini tidak terpesan, tambahkan ke daftar kursi tersedia
        if (!$seat['is_booked']) {
            $availableSeats[] = [
                'id' => $seat['id'],
                'row_label' => $seat['row_label'],
                'seat_number' => $seat['seat_number'],
                'seat_code' => $seat['seat_code'],
                'row_index' => $row,
                'col_index' => $col
            ];
        }
        
        // Panggilan rekursif untuk kolom berikutnya dalam baris yang sama
        return $this->findAvailableSeatsRecursive($seatsArray2D, $row, $col + 1, $availableSeats);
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
