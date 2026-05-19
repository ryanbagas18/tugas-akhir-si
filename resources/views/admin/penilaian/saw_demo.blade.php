@extends('layouts.app')

@section('title', 'Perhitungan SAW')
@section('page_title', 'Perhitungan Nilai Akhir (Metode Simple Additive Weighting)')

@section('content')
@php
    
    $weights        = $weights ?? [];
    $alternatives   = $alternatives ?? [];
    $normalizedRows = $normalizedRows ?? [];
    $ranked         = $ranked ?? [];
    $countTrainee   = $countTrainee ?? 0;
    $countAspek     = $countAspek ?? count($weights);
@endphp

<div class="row">
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header">
                <h4>Ringkas: Langkah Metode Simple Additive Weighting</h4>
            </div>
            <div class="card-body">
                <ol class="mb-4">
                    <li>Identifikasi kriteria dan jenis atribut (benefit/cost).</li>
                    <li>Tetapkan bobot kepentingan tiap kriteria (W).</li>
                    <li>Isi nilai/penilaian tiap alternatif (X).</li>
                    <li>Normalisasi matriks (R):
                        <div class="mt-2">
                            <span class="badge badge-info">Benefit</span>
                            <code>Rij = Xij / Max Xij</code> 
                        </div>
                        <div class="mt-1">
                            <span class="badge badge-secondary">Cost</span>
                            <code>Rij = Min Xij / Xij</code>
                        </div>
                    </li>
                    <li>Hitung nilai akhir:
                        <div class="mt-2">
                            <code>Vi = Σ (Wj × rij)</code> 
                        </div>
                        Nilai terbesar = peringkat tertinggi.
                    </li>
                </ol>
                <p class="mb-0">
                    Hasil ini diambil dari <strong>semua data penilaian audisi</strong> (bobot & nilai per aspek) yang ada di sistem.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- BAGIAN: HASIL PERHITUNGAN (Hanya muncul jika ada data) --}}
@if (empty($weights) || empty($alternatives))
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Belum ada data penilaian yang cukup untuk dihitung. <br>
        (Aspek: {{ $countAspek }}, Peserta Dinilai: {{ $countTrainee }})
    </div>
@else

    {{-- TABEL 1: BOBOT KRITERIA --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Tabel 1. Bobot Kriteria (W)</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Kriteria</th>
                                    <th>Bobot</th>
                                    <th>Max Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($weights as $w)
                                    <tr>
                                        <td>{{ $w['code'] }}</td>
                                        <td>{{ $w['name'] }}</td>
                                        <td>{{ number_format($w['weight'], 2) }} ({{ $w['weight'] * 100 }}%)</td>
                                        <td>{{ $w['max'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- TABEL 2: NILAI MENTAH --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Tabel 2. Nilai Mentah (X) (Hasil input user)</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Peserta</th>
                                    @foreach ($weights as $w)
                                        <th>{{ $w['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alternatives as $alt)
                                    <tr>
                                        <td>{{ $alt['name'] }}</td>
                                        @foreach ($weights as $w)
                                            <td>{{ $alt['scores'][$w['code']] ?? 0 }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL 3: MATRIKS TERNORMALISASI --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tabel 3. Matriks Ternormalisasi (R)</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Peserta</th>
                                    @foreach ($weights as $w)
                                        <th>{{ str_replace('C', 'R', $w['code']) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alternatives as $alt)
                                    <tr>
                                        <td>{{ $alt['name'] }}</td>
                                        @foreach ($weights as $w)
                                            <td>{{ number_format($normalizedRows[$alt['name']][$w['code']] ?? 0, 3) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL 4: HASIL PERANKINGAN --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header text-white">
                    <h4>Tabel 4. Hasil Perankingan & Klasifikasi</h4>
                    <div class="card-header-action">
                        <span class="badge badge-light text-dark">Vi = Σ (Wj × rij)</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">Peringkat</th>
                                    <th>Peserta</th>
                                    <th class="text-center">Skor Akhir (V)</th>
                                    <th class="text-center">Klasifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ranked as $row)
                                    <tr>
                                        <td class="font-weight-bold text-center">#{{ $row['rank'] }}</td>
                                        <td>{{ $row['name'] }}</td>
                                        
                                        <td class="font-weight-bold text-center">
                                            {{ number_format($row['score'] * 100, 2) }}%
                                        </td>
                                        
                                        <td class="text-center">
                                            @php
                                                $namaKlasifikasi = $row['klasifikasi'] 
                                                    ? $row['klasifikasi']->nama_klasifikasi 
                                                    : 'Belum diklasifikasi';
                                             
                                                $badgeClass = 'badge-secondary';
                                                if($namaKlasifikasi === 'Allegro') $badgeClass = 'badge-success';
                                                elseif($namaKlasifikasi === 'Andante') $badgeClass = 'badge-primary';
                                                elseif($namaKlasifikasi === 'Adagio') $badgeClass = 'badge-warning';
                                            @endphp
                                            <span class="badge {{ $badgeClass }} px-3">{{ $namaKlasifikasi }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-whitesmoke">
                    <p class="mb-0">
                        <strong>Keterangan:</strong> Klasifikasi ditentukan otomatis berdasarkan <strong>Skor Akhir (V)</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

@endif
@endsection