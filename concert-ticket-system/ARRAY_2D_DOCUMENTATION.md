# Dokumentasi Struktur Data Array 2 Dimensi

## Overview
Sistem Concert Ticket telah dimodifikasi untuk menggunakan **struktur data array 2 dimensi** dalam merepresentasikan kursi konser.

## Struktur Array 2D

### Format Data
```php
$seatsArray2D = [
    // Baris 0 (Row A)
    0 => [
        0 => ['id' => 1, 'row_label' => 'A', 'seat_number' => 1, 'is_booked' => false, ...],
        1 => ['id' => 2, 'row_label' => 'A', 'seat_number' => 2, 'is_booked' => false, ...],
        ...
    ],
    // Baris 1 (Row B)
    1 => [
        0 => ['id' => 11, 'row_label' => 'B', 'seat_number' => 1, 'is_booked' => true, ...],
        1 => ['id' => 12, 'row_label' => 'B', 'seat_number' => 2, 'is_booked' => false, ...],
        ...
    ],
    ...
];
```

### Akses Data
- **Baris (Row)**: `$seatsArray2D[row_index]` - Dimensi pertama
- **Kolom (Seat)**: `$seatsArray2D[row_index][col_index]` - Dimensi kedua
- **Contoh**: `$seatsArray2D[0][4]` mengakses kursi ke-5 di baris A (Row 0, Seat 5)

## Implementasi

### 1. Konversi ke Array 2D (`convertToArray2D`)

```php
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
            $seatData = $concert->seats->first(function($s) use ($rowLabel, $seat) {
                return $s->row_label === $rowLabel && $s->seat_number == $seat;
            });
            
            if ($seatData) {
                $seatsArray2D[$row][$seat - 1] = [...];
            }
        }
    }
    
    return $seatsArray2D;
}
```

**Fungsi**: Mengkonversi data kursi dari database ke format array 2 dimensi [baris][kolom]

### 2. Pencarian Iteratif (`findAvailableSeatsIterative`)

```php
private function findAvailableSeatsIterative($seatsArray2D)
{
    $availableSeats = [];
    
    // Iterasi melalui setiap baris (dimensi pertama)
    for ($row = 0; $row < count($seatsArray2D); $row++) {
        // Iterasi melalui setiap kolom/kursi dalam baris (dimensi kedua)
        for ($col = 0; $col < count($seatsArray2D[$row]); $col++) {
            $seat = $seatsArray2D[$row][$col];
            
            if (!$seat['is_booked']) {
                $availableSeats[] = [...];
            }
        }
    }
    
    return $availableSeats;
}
```

**Karakteristik**:
- Menggunakan 2 loop bersarang (nested loops)
- Loop luar: iterasi baris
- Loop dalam: iterasi kolom dalam setiap baris
- Kompleksitas waktu: O(n × m) dimana n = jumlah baris, m = jumlah kursi per baris

### 3. Pencarian Rekursif (`findAvailableSeatsRecursive`)

```php
private function findAvailableSeatsRecursive($seatsArray2D, $row = 0, $col = 0, $availableSeats = [])
{
    // Kasus dasar: jika sudah memeriksa semua baris
    if ($row >= count($seatsArray2D)) {
        return $availableSeats;
    }
    
    // Kasus dasar: jika sudah memeriksa semua kolom di baris ini
    if ($col >= count($seatsArray2D[$row])) {
        return $this->findAvailableSeatsRecursive($seatsArray2D, $row + 1, 0, $availableSeats);
    }
    
    $seat = $seatsArray2D[$row][$col];
    
    if (!$seat['is_booked']) {
        $availableSeats[] = [...];
    }
    
    // Panggilan rekursif untuk kolom berikutnya
    return $this->findAvailableSeatsRecursive($seatsArray2D, $row, $col + 1, $availableSeats);
}
```

**Karakteristik**:
- Menggunakan rekursi untuk menelusuri array 2D
- Parameter: `$row` (baris saat ini), `$col` (kolom saat ini)
- Bergerak kolom per kolom, baris per baris
- Kasus dasar: ketika semua baris telah diproses

## Perbandingan dengan Implementasi Sebelumnya

### Sebelum (Array 1D)
```php
$seats = [
    ['id' => 1, 'row_label' => 'A', 'seat_number' => 1, ...],
    ['id' => 2, 'row_label' => 'A', 'seat_number' => 2, ...],
    ['id' => 3, 'row_label' => 'A', 'seat_number' => 3, ...],
    ...
];

// Akses: $seats[0], $seats[1], $seats[2]...
```

### Sesudah (Array 2D)
```php
$seatsArray2D = [
    0 => [  // Baris A
        0 => ['id' => 1, ...],  // Kursi 1
        1 => ['id' => 2, ...],  // Kursi 2
        2 => ['id' => 3, ...],  // Kursi 3
    ],
    1 => [  // Baris B
        0 => ['id' => 11, ...], // Kursi 1
        ...
    ],
];

// Akses: $seatsArray2D[0][0], $seatsArray2D[0][1], $seatsArray2D[1][0]...
```

## Keuntungan Array 2D

1. **Representasi Natural**: Lebih sesuai dengan layout fisik kursi (baris × kolom)
2. **Akses Terstruktur**: Mudah mengakses kursi berdasarkan posisi baris dan kolom
3. **Visualisasi Lebih Baik**: Struktur data cocok dengan representasi visual kursi
4. **Operasi Matriks**: Memudahkan operasi berbasis baris/kolom (misal: cek ketersediaan per baris)

## Kompleksitas

### Konversi ke Array 2D
- **Waktu**: O(n × m) - n baris, m kursi per baris
- **Space**: O(n × m) - menyimpan semua kursi

### Pencarian Iteratif
- **Waktu**: O(n × m) - memeriksa semua kursi
- **Space**: O(k) - k adalah jumlah kursi tersedia

### Pencarian Rekursif
- **Waktu**: O(n × m) - memeriksa semua kursi
- **Space**: O(n × m) - stack rekursi + hasil

## Contoh Penggunaan

```php
// Konversi ke array 2D
$seatsArray2D = $this->convertToArray2D($concert);

// Akses kursi tertentu
$seatA1 = $seatsArray2D[0][0];  // Baris A, Kursi 1
$seatB5 = $seatsArray2D[1][4];  // Baris B, Kursi 5

// Cek ketersediaan baris A
$rowAAvailable = true;
for ($col = 0; $col < count($seatsArray2D[0]); $col++) {
    if ($seatsArray2D[0][$col]['is_booked']) {
        $rowAAvailable = false;
        break;
    }
}

// Cari kursi tersedia
$available = $this->findAvailableSeatsIterative($seatsArray2D);
// atau
$available = $this->findAvailableSeatsRecursive($seatsArray2D);
```

## Testing

Untuk memverifikasi implementasi array 2D:

1. Jalankan aplikasi dan buka halaman konser
2. Periksa panel "Struktur Data Array 2D" di sidebar kanan
3. Verifikasi:
   - Dimensi array (jumlah baris × kolom)
   - Total elemen sesuai dengan total kursi
   - Pencarian kursi berfungsi dengan benar

## File yang Dimodifikasi

- `app/Http/Controllers/ConcertController.php` - Implementasi array 2D dan algoritma pencarian
- `resources/views/concerts/show.blade.php` - Menampilkan informasi struktur array 2D
