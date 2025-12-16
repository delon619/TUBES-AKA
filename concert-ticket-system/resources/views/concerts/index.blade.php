@extends('layouts.app')

@section('title', 'Konser Tersedia')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Konser Tersedia</h1>
    </div>
</div>

<div class="row">
    @foreach($concerts as $concert)
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">{{ $concert->name }}</h3>
            </div>
            <div class="card-body">
                <p class="card-text">
                    <strong>🎤 Artis:</strong> {{ $concert->artist }}<br>
                    <strong>📅 Tanggal:</strong> {{ $concert->date->format('d M Y') }}<br>
                    <strong>🕐 Waktu:</strong> {{ $concert->date->format('H:i') }}<br>
                    <strong>📍 Tempat:</strong> {{ $concert->venue }}
                </p>
                
                <hr>
                
                <div class="row text-center">
                    <div class="col-4">
                        <div class="stat-box">
                            <h4 class="text-primary">{{ $concert->seats_count }}</h4>
                            <small>Total Kursi</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h4 class="text-success">{{ $concert->available_seats_count }}</h4>
                            <small>Tersedia</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h4 class="text-danger">{{ $concert->booked_seats_count }}</h4>
                            <small>Terpesan</small>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="alert alert-info mb-3">
                    <small>
                        <strong>Metode Pencarian:</strong> 
                        @if($concert->id == 1)
                            <span class="badge bg-primary">Iteratif</span>
                        @else
                            <span class="badge bg-success">Rekursif</span>
                        @endif
                    </small>
                </div>
                
                <a href="{{ route('concerts.show', $concert->id) }}" class="btn btn-primary w-100">
                    Lihat & Pesan Kursi
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
