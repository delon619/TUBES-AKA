@extends('layouts.app')

@section('title', $concert->name)

@section('styles')
<style>
    .seat {
        width: 45px;
        height: 45px;
        margin: 5px;
        border: 2px solid #333;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .seat.available {
        background-color: #28a745;
        color: white;
    }
    
    .seat.available:hover {
        background-color: #218838;
        transform: scale(1.1);
    }
    
    .seat.booked {
        background-color: #dc3545;
        color: white;
        cursor: not-allowed;
    }
    
    .row-label {
        font-weight: bold;
        font-size: 18px;
        margin-right: 10px;
        min-width: 30px;
        display: inline-block;
    }
    
    .seat-row {
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    
    .stage {
        background-color: #212529;
        color: white;
        padding: 20px;
        text-align: center;
        border-radius: 8px;
        margin-bottom: 30px;
        font-size: 24px;
        font-weight: bold;
    }
    
    .legend {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 20px 0;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .legend-box {
        width: 30px;
        height: 30px;
        border-radius: 5px;
        border: 2px solid #333;
    }
    
    .performance-box {
        background-color: #17a2b8;
        color: white;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $concert->name }}</h1>
            <a href="{{ route('concerts.index') }}" class="btn btn-secondary">← Kembali ke Daftar Konser</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Pilih Kursi Anda</h4>
            </div>
            <div class="card-body">
                <!-- Stage -->
                <div class="stage">
                    PANGGUNG
                </div>

                <!-- Legend -->
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-box" style="background-color: #28a745;"></div>
                        <span>Tersedia</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box" style="background-color: #dc3545;"></div>
                        <span>Terpesan</span>
                    </div>
                </div>

                <!-- Seats -->
                <div class="seats-container mt-4">
                    @foreach($seatsByRow as $rowLabel => $seats)
                    <div class="seat-row">
                        <span class="row-label">{{ $rowLabel }}</span>
                        <div class="seats">
                            @foreach($seats->sortBy('seat_number') as $seat)
                            <div class="seat {{ $seat->is_booked ? 'booked' : 'available' }}" 
                                 data-seat-id="{{ $seat->id }}"
                                 data-seat-code="{{ $seat->seat_code }}"
                                 data-is-booked="{{ $seat->is_booked ? 'true' : 'false' }}"
                                 @if(!$seat->is_booked)
                                 onclick="selectSeat({{ $seat->id }}, '{{ $seat->seat_code }}')"
                                 @endif
                                 title="{{ $seat->is_booked ? 'Dipesan oleh: ' . $seat->booked_by : 'Tersedia - Klik untuk memesan' }}">
                                {{ $seat->seat_number }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Concert Info -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Informasi Konser</h5>
            </div>
            <div class="card-body">
                <p><strong>🎤 Artis:</strong> {{ $concert->artist }}</p>
                <p><strong>📅 Tanggal:</strong> {{ $concert->date->format('d M Y') }}</p>
                <p><strong>🕐 Waktu:</strong> {{ $concert->date->format('H:i') }}</p>
                <p><strong>📍 Tempat:</strong> {{ $concert->venue }}</p>
                <hr>
                <p><strong>Total Kursi:</strong> {{ $concert->seats->count() }}</p>
                <p><strong>Tersedia:</strong> <span class="text-success">{{ count($availableSeats) }}</span></p>
                <p><strong>Terpesan:</strong> <span class="text-danger">{{ $concert->seats->where('is_booked', true)->count() }}</span></p>
            </div>
        </div>

        <!-- Performance Info -->
        <div class="performance-box">
            <h5 class="mb-3">⚡ Performa Pencarian</h5>
            <p class="mb-2"><strong>Metode:</strong> {{ $searchMethod }}</p>
            <p class="mb-0"><strong>Waktu Eksekusi:</strong> {{ number_format($executionTime, 4) }} ms</p>
            <small class="d-block mt-2">Waktu yang dibutuhkan untuk menemukan {{ count($availableSeats) }} kursi tersedia</small>
        </div>

        <!-- Booking Form -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Pesan Kursi</h5>
            </div>
            <div class="card-body">
                <form id="bookingForm" method="POST" action="">
                    @csrf
                    <div class="mb-3">
                        <label for="selectedSeat" class="form-label">Kursi Dipilih</label>
                        <input type="text" class="form-control" id="selectedSeat" readonly placeholder="Klik kursi untuk memilih">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Anda</label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Masukkan nama Anda">
                    </div>
                    <button type="submit" class="btn btn-success w-100" id="bookButton" disabled>
                        Pesan Kursi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let selectedSeatId = null;
let selectedSeatCode = null;

function selectSeat(seatId, seatCode) {
    selectedSeatId = seatId;
    selectedSeatCode = seatCode;
    
    // Update form
    document.getElementById('selectedSeat').value = seatCode;
    document.getElementById('bookButton').disabled = false;
    
    // Update form action
    const form = document.getElementById('bookingForm');
    form.action = `/concerts/{{ $concert->id }}/seats/${seatId}/book`;
    
    // Highlight selected seat
    document.querySelectorAll('.seat.available').forEach(seat => {
        seat.style.border = '2px solid #333';
    });
    document.querySelector(`[data-seat-id="${seatId}"]`).style.border = '3px solid #ffc107';
}
</script>
@endsection
