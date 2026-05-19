@extends('layouts.app')

@section('title', 'Jadwal Latihan')
@section('page_title', 'Jadwal Latihan')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('error'))
            <div class="alert alert-danger shadow-sm border-0">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Jadwal Latihan - {{ $trainee->user->name }}
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Jenis Sesi</th>
                                <th>Lokasi</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latihans as $latihan)
                                <tr>
                                    <td>{{ $latihan->tanggal_sesi->format('d/m/Y') }}</td>
                                    <td>{{ $latihan->waktu_mulai->format('H:i') }} - {{ $latihan->waktu_selesai->format('H:i') }}</td>
                                    <td>
                                        <span class="badge badge-primary">{{ ucfirst($latihan->jenis_sesi) }}</span>
                                    </td>
                                    <td>{{ $latihan->lokasi ?? '-' }}</td>
                                    <td>
                                        @if($latihan->status_kehadiran)
                                            @switch($latihan->status_kehadiran)
                                                @case('hadir')
                                                    <span class="badge badge-success">Hadir</span>
                                                    @break
                                                @case('izin')
                                                    <span class="badge badge-warning">Izin</span>
                                                    @break
                                                @case('sakit')
                                                    <span class="badge badge-info">Sakit</span>
                                                    @break
                                                @case('alpha')
                                                    <span class="badge badge-danger">Alpha</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">{{ $latihan->status_kehadiran }}</span>
                                            @endswitch
                                        @else
                                            <span class="text-muted">Belum ada presensi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="fas fa-calendar-times mr-2"></i>
                                        Belum ada jadwal latihan untuk periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 3. INFO --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Penting
                </h6>
                <ul class="mb-0">
                    <li>Semua jadwal latihan untuk periode aktif akan ditampilkan di sini.</li>
                    <li>Status kehadiran akan diperbarui setelah pengurus melakukan input presensi.</li>
                    <li>Pastikan hadir tepat waktu untuk setiap sesi latihan.</li>
                    <li>Hubungi pengurus jika ada pertanyaan mengenai jadwal.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
