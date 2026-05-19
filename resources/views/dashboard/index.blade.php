@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')

@section('content')

@php
    $traineeData = $extra['trainee_data'] ?? null;
@endphp

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-left-primary">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h4 class="mb-1 font-weight-bold text-primary">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 text-muted">
                     Login sebagai: 
                        <span class="text-primary"><strong>{{ strtoupper(str_replace('_',' ', $peran)) }}</strong></span>
                    </p>
                </div>
                <div class="d-none d-md-block text-right text-muted small">
                    <i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- DASHBOARD ADMIN & DIVISI PELATIHAN --}}
@if(in_array($peran, ['admin', 'divisi_pelatihan']))
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pendaftar</div>
                            <div class="mt-1 small text-muted">Jumlah seluruh formulir masuk.</div><br>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_pendaftar'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Trainee Aktif</div>
                            <div class="mt-1 small text-muted">Trainee yang masih dalam proses seleksi.</div><br>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['trainee_aktif'] }}</div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jadwal Audisi</div>
                            <div class="mt-1 small text-muted">Jumlah slot jadwal audisi aktif.</div><br>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['jadwal_audisi_aktif'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Trainee Lulus</div>
                            <div class="mt-1 small text-muted">Trainee yang sudah dinyatakan lulus menjadi anggota.</div><br>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['trainee_lulus'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MONITORING TAHAPAN AUDISI --}}
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-line mr-2"></i>Monitoring Tahapan Audisi</h6>
                    @if($extra['periode_aktif'])
                        <div class="font-weight-bold">Periode audisi aktif: {{ $extra['periode_aktif']->nama_periode }}</strong></div>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4 mb-4">
                            <h3 class="font-weight-bold text-danger mb-1">{{ $extra['count_belum_jadwal'] }}</h3><br>
                            <h6 class="font-weight-bold text-dark">Belum Pilih Jadwal</h6>
                            <p class="small text-muted px-2">Trainee aktif yang <b>belum booking</b> jadwal audisi.</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <h3 class="font-weight-bold text-warning mb-1">{{ $extra['count_menunggu_nilai'] }}</h3><br>
                            <h6 class="font-weight-bold text-dark">Menunggu Audisi</h6>
                            <p class="small text-muted px-2">Trainee aktif yang <b>sudah booking jadwal audisi,</b> namun belum dilakukan peniliaian.</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <h3 class="font-weight-bold text-success mb-1">{{ $extra['count_selesai_dinilai'] }}</h3><br>
                            <h6 class="font-weight-bold text-dark">Selesai Dinilai</h6>
                            <p class="small text-muted px-2">Trainee aktif yang <b>sudah selesai</b> proses audisinya (nilai & klasifikasi sudah muncul).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- DASHBOARD DIVISI KEANGGOTAAN --}}
@elseif($peran == 'divisi_keanggotaan')


    {{-- MONITORING KEHADIRAN DAN LATIHAN --}}
    @if($extra['latihan_terakhir'])
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="text-primary font-weight-bold">Riwayat Latihan Terakhir</h6>
                    </div>
                    <div class="card-body">
                        <div>
                            <h5 class="font-weight-bold text-dark">{{ $extra['latihan_terakhir']->nama_sesi }}</h5>
                            <p><i class="fas fa-calendar mr-2"></i> {{ \Carbon\Carbon::parse($extra['latihan_terakhir']->tanggal_sesi)->translatedFormat('d F Y') }}</p>
                            <p class="h6 font-weight-bold">
                                Kehadiran: {{ $extra['hadir_terakhir'] }}  Hadir
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    

{{-- DASHBOARD PELATIH --}}
@elseif($peran === 'pelatih')

<div class="section-body">
    
    {{-- DAFTAR AGENDA LATIHAN PERIODE AKTIF --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header py-3 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-check mr-2"></i>Agenda Latihan Periode Aktif
                    </h6>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Tabel Daftar Agenda Latihan --}}
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="40%">Hari & Tanggal</th>
                                    <th width="45%">Judul Sesi Latihan</th>
                                    <th width="15%">Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $periodeAktif = Periode::where('status', 'aktif')
                                        ->where('jenis_periode', 'latihan') 
                                        ->first();
                                    
                                    if ($periodeAktif) {
                                        $agendaLatihan = Latihan::where('id_periode', $periodeAktif->id_periode)
                                            ->orderBy('tanggal_sesi', 'asc') 
                                            ->get();
                                    } else {
                                        $agendaLatihan = collect(); // Kosong jika tidak ada periode latihan aktif
                                    }
                                @endphp
                                
                                @if($agendaLatihan->count() > 0)
                                    @foreach($agendaLatihan as $index => $latihan)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <span class="badge badge-info">
                                                            {{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('l') }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <strong>{{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d F Y') }}</strong>
                                                        <br>
                                                        @if($latihan->waktu_mulai)
                                                            <span class="text-muted">{{ \Carbon\Carbon::parse($latihan->waktu_mulai)->format('H:i') }} WIB</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $latihan->nama_latihan ?? $latihan->nama_sesi }}</strong>
                                            </td>
                                            <td>
                                                {{-- Form kehadiran pelatih --}}
                                                <form method="POST" action="{{ route('pelatih.update.kehadiran', $latihan->id_sesi) }}" style="display: inline;">
                                                    @csrf
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" 
                                                               class="custom-control-input" 
                                                               name="kehadiran_pelatih"
                                                               value="1"
                                                               id="kehadiran_{{ $latihan->id_sesi }}"
                                                               @if($latihan->kehadiran_pelatih) checked @endif
                                                               onchange="this.form.submit()">
                                                        <label class="custom-control-label" for="kehadiran_{{ $latihan->id_sesi }}">
                                                            @if($latihan->kehadiran_pelatih) <strong>Hadir</strong> @else <strong>Tidak Hadir</strong> @endif
                                                        </label>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center py-4">
                                            <p class="text-muted mb-0">
                                                @if(isset($periodeAktif) && $periodeAktif)
                                                    <i class="fas fa-calendar-check mr-2"></i>
                                                    Tidak ada latihan pada periode ini
                                                @else
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                                    Tidak ada periode latihan yang aktif
                                                @endif
                                            </p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- DASHBOARD TRAINEE --}}
@elseif($peran === 'trainee')

    @if($extra['trainee_data'])
        {{-- STATUS PERJALANAN --}}
        <div class="row mb-4">
            <div class="col-12">
                @if($stats['status'] == 'lulus')
                    <div class="alert alert-success border-0 shadow-sm">
                        <h5 class="font-weight-bold mb-1"><i class="fas fa-award mr-2"></i>Selamat! Anda Lulus</h5>
                        <p class="mb-0 small">Anda telah resmi menjadi anggota aktif. Silakan hubungi pengurus.</p>
                    </div>
                @elseif($stats['status'] == 'gagal')
                    <div class="alert alert-danger border-0 shadow-sm">
                        <h5 class="font-weight-bold mb-1"><i class="fas fa-times-circle mr-2"></i>Belum Berhasil</h5>
                        <p class="mb-0 small">Jangan menyerah! Anda dapat mencoba kembali di periode selanjutnya.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            {{-- JADWAL SAYA --}}
            <div class="col-lg-7 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-3 bg-white border-bottom">
                        <h6 class="m-0 font-weight-bold text-primary">Detail Jadwal Audisi Saya</h6>
                    </div>
                    <div class="card-body">
                        @if($stats['jadwal'])
                            <div class="row text-center py-2">
                                <div class="col-4 border-right">
                                    <small class="text-muted text-uppercase d-block">Tanggal</small>
                                    <strong class="text-dark">{{ \Carbon\Carbon::parse($stats['jadwal']->tanggal_audisi)->translatedFormat('d F Y') }}</strong>
                                </div>
                                <div class="col-4 border-right">
                                    <small class="text-muted text-uppercase d-block">Waktu</small>
                                    <strong class="text-dark">{{ \Carbon\Carbon::parse($stats['jadwal']->waktu_mulai)->format('H:i') }} WIB</strong>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted text-uppercase d-block">Lokasi</small>
                                    <strong class="text-primary">{{ $stats['jadwal']->lokasi }}</strong>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="text-muted small mb-3">Anda belum memiliki jadwal audisi.</p>
                                <a href="{{ route('trainee.booking.index') }}" class="btn btn-primary btn-sm px-4">Pilih Jadwal</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- CAPAIAN SAYA --}}
            <div class="col-lg-5 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-3 bg-white border-bottom">
                        <h6 class="m-0 font-weight-bold text-primary">Capaian & Progres</h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">Nilai Akhir</h6>
                                    <small class="text-muted">Hasil evaluasi pelatih</small>
                                </div>
                                <span class="h5 font-weight-bold text-primary mb-0">{{ $stats['nilai'] ?? '-' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">Total Kehadiran</h6>
                                    <small class="text-muted">Partisipasi sesi latihan</small>
                                </div>
                                <span class="badge badge-success px-3 py-2">{{ $stats['total_presensi'] }} Sesi</span>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 text-center py-3">
                        <a href="{{ route('rapor.show', auth()->user()->trainee->id_trainee) }}" class="btn btn-sm btn-primary btn-block">Buka Rapor Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 shadow-sm">
            <i class="fas fa-exclamation-triangle mr-2"></i> Data Trainee Anda belum disinkronkan. Hubungi Admin.
        </div>
    @endif

@endif

@endsection

@push('styles')
<style>
    /* Styling agar konsisten dengan halaman lain */
    .card { border-radius: 4px; }
    .border-left-primary { border-left: .25rem solid #4e73df!important; }
    .border-left-success { border-left: .25rem solid #1cc88a!important; }
    .border-left-info { border-left: .25rem solid #36b9cc!important; }
    .border-left-warning { border-left: .25rem solid #f6c23e!important; }
    .badge { font-weight: 500; font-size: 85%; }
    .italic { font-style: italic; }
    
    /* Custom styling untuk agenda table */
    .table th { border-top: none; font-weight: 600; }
    .form-check-input:checked { background-color: #4e73df; border-color: #4e73df; }
    .agenda-checkbox:checked + .form-check-label::before { background-color: #4e73df; }
</style>
@endpush

@push('scripts')
<script>
// Simple form submit untuk switch kehadiran
function updateKehadiranSwitch(checkbox) {
    // Update label text
    const label = checkbox.nextElementSibling;
    label.innerHTML = checkbox.checked ? '<strong>Hadir</strong>' : '<strong>Tidak Hadir</strong>';
    
    // Submit form
    checkbox.form.submit();
}
</script>
@endpush