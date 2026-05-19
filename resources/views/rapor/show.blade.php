@extends('layouts.app')

@section('title', 'Detail Rapor')
@section('page_title', 'Rapor Trainee')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        @if(optional(Auth::user()->userRole)->peran == 'trainee' && !$trainee->rapor_diterbitkan)
            <div class="card shadow border-0 mt-5">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clock fa-4x text-light mb-4"></i>
                    <h4 class="font-weight-bold text-dark">Rapor Belum Diterbitkan</h4>
                    <p class="text-muted">
                        Hasil evaluasi Anda akan terbit setelah seluruh tahapan<br>
                        Choir Camp and Concert berakhir. 
                    </p>
                </div>
            @else
            
            @if($trainee->status == 'lulus')
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                        <div>
                            <h6 class="mb-0 font-weight-bold">HASIL EVALUASI AKHIR: LULUS</h6>
                            <small>Selamat! Anda telah resmi didaftarkan sebagai Anggota Aktif.</small>
                        </div>
                    </div>
                </div>
            @elseif($trainee->status == 'mengulang')
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-redo fa-2x mr-3 text-warning"></i>
                        <div>
                            <h6 class="mb-0 font-weight-bold">HASIL EVALUASI AKHIR: MENGULANG</h6>
                            <small>Silakan tingkatkan kemampuan Anda dan ikuti pelatihan pada periode berikutnya.</small>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Rapor</h6>
                    <div>
                        @if(in_array(optional(Auth::user()->userRole)->peran, ['admin', 'divisi_pelatihan']))
                            <a href="{{ route('rapor.list') }}" class="btn btn-light border btn-sm text-secondary font-weight-bold">
                                Kembali ke Daftar
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- BIODATA --}}
                        <div class="col-md-7">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th class="bg-light" width="40%">Nama Lengkap</th>
                                    <td class="font-weight-bold">{{ $trainee->user->name }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Kelompok Penilaian</th>
                                    <td>{{ $trainee->klasifikasi->nama_klasifikasi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Kelompok Suara</th>
                                    <td>{{ $trainee->jenis_suara ?? '-' }}</td>
                                </tr>


                                <tr>
                                    <th class="bg-light">Presensi Camp</th>
                                    <td>
                                        @if($statistik['sudah_camp'])
                                            <span class="text-success font-weight-bold small"><i class="fas fa-check-circle"></i> HADIR</span>
                                        @else
                                            <span class="text-danger font-weight-bold small"><i class="fas fa-times-circle"></i> TIDAK HADIR / BELUM DATA</span>
                                        @endif
                                    </td>
                                </tr>
                                
                                <tr>    
                                    <th class="bg-light">Presensi Konser</th>
                                    <td>
                                        @if($statistik['sudah_konser'])
                                            <span class="text-success font-weight-bold small"><i class="fas fa-check-circle"></i> HADIR</span>
                                        @else
                                            <span class="text-danger font-weight-bold small"><i class="fas fa-times-circle"></i> TIDAK HADIR / BELUM DATA</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Nilai Akhir</th>
                                    <td><h5 class="mb-0 font-weight-bold text-primary">{{ $trainee->nilai_akhir ?? 0 }}%</h5></td>
                                </tr>
                            </table>
                        </div>

                        {{-- RINGKASAN AKTIVITAS --}}
                        <div class="col-md-5">
                            <div class="card bg-light shadow-none border-0 mb-3">
                                <div class="card-body py-3">
                                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                        <span>Presensi Latihan</span>
                                        @php
                                            $persenPresensi = $statistik['presensi']['total'] > 0 ? 
                                                round(($statistik['presensi']['hadir'] / $statistik['presensi']['total']) * 100) : 0;
                                        @endphp
                                        <span class="font-weight-bold">{{ $statistik['presensi']['hadir'] }} / {{ $statistik['presensi']['total'] }} ({{ $persenPresensi }}%)</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Kuis Selesai</span>
                                        <span class="font-weight-bold">{{ $statistik['tugas_kuis']['selesai'] }} / {{ $statistik['tugas_kuis']['total'] }}</span>
                                    </div>
                                </div>
                            </div>
                            @if(isset($aspekTerendah))
                                <div class="alert alert-light border shadow-none mb-0">
                                    <small class="text-uppercase text-muted font-weight-bold" style="font-size: 70%">Saran Fokus Pengembangan:</small>
                                    <div class="font-weight-bold text-dark small">{{ $aspekTerendah['aspek'] }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- STATUS OTOMATIS BERDASARKAN KRITERIA - HANYA UNTUK ADMIN/PELATIHAN --}}
                    @if(in_array(optional(Auth::user()->userRole)->peran, ['admin', 'divisi_pelatihan']))
                    <div class="mt-4 p-3 border rounded bg-light border-left-primary">
                        <h6 class="mb-3 text-dark font-weight-bold small text-uppercase">Status Kelulusan Otomatis</h6>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Proses Kelulusan Otomatis:</strong> Rapor otomatis terbit dan status ditentukan berdasarkan:
                            <ul class="mb-0 mt-2">
                                <li>Kehadiran ≥ 75%</li>
                                <li>Hadir di sesi Camp</li>
                                <li>Hadir di sesi Konser</li>
                            </ul>
                        </div>
                        @if($trainee->status == 'lulus')
                            <div class="alert alert-success mb-0 mt-2">
                                <i class="fas fa-check-circle mr-2"></i>
                                <strong>LULUS - Menjadi Anggota:</strong> Memenuhi semua kriteria kelulusan.
                            </div>
                        @elseif($trainee->status == 'mengulang')
                            <div class="alert alert-warning mb-0 mt-2">
                                <i class="fas fa-redo mr-2"></i>
                                <strong>MENGULANG:</strong> 
                                @php
                                    $alasan = [];
                                    if ($statistik['presensi']['total'] > 0 && ($statistik['presensi']['hadir'] / $statistik['presensi']['total'] * 100 < 75)) {
                                        $alasan[] = 'Absensi < 75%';
                                    }
                                    if (!$statistik['sudah_camp']) {
                                        $alasan[] = 'Tidak hadir di Camp';
                                    }
                                    if (!$statistik['sudah_konser']) {
                                        $alasan[] = 'Tidak hadir di Konser';
                                    }
                                @endphp
                                {{ implode(', ', $alasan) }}
                            </div>
                        @else
                            <div class="alert alert-secondary mb-0 mt-2">
                                <i class="fas fa-clock mr-2"></i>
                                <strong>MENUNGGU EVALUASI:</strong> Proses kelulusan otomatis akan berjalan saat periode selesai.
                            </div>
                        @endif
                    </div>
                    @endif

                    {{-- TABEL DETAIL NILAI --}}
                    <div class="mt-5">
                        <h6 class="font-weight-bold mb-3 text-dark">Detail Penilaian Kompetensi</h6>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered border">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th>ASPEK PENILAIAN</th>
                                        <th class="text-center">SKOR</th>
                                        <th>CATATAN PELATIH</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($daftarNilai as $row)
                                    <tr>
                                        <td class="font-weight-bold text-dark small">{{ $row['aspek'] }}</td>
                                        <td class="text-center">
                                            @if($row['max'] == 0)
                                                <span>Deskriptif</span>
                                            @else
                                                <strong>{{ $row['skor'] }}</strong> / <span class="text-muted">{{ $row['max'] }}</span>
                                            @endif
                                        </td>
                                       
                                        <td>{{ $row['catatan'] ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- RIWAYAT KUIS TERBARU --}}
                    @if(isset($kuisAssignments) && count($kuisAssignments) > 0)
                    <div class="mt-5">
                        <h6 class="font-weight-bold mb-3 text-dark">Riwayat Kuis Terbaru</h6>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered border">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kuis</th>
                                        <th class="text-center">Jumlah Soal</th>
                                        <th class="text-center">Benar</th>
                                        <th class="text-center">Skor</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kuisAssignments as $assignment)
                                    <tr>
                                        <td class="small">
                                            {{ $assignment->completed_at ? $assignment->completed_at->format('d M Y') : '-' }}
                                        </td>
                                        <td class="small">
                                            {{ $assignment->judul_paket ?? 'Paket Kuis' }}
                                        </td>
                                        <td class="text-center small">{{ $assignment->jumlah_soal }}</td>
                                        <td class="text-center small">{{ $assignment->jumlah_benar }}</td>
                                        <td class="text-center small">
                                            @if($assignment->total_skor)
                                                <strong>{{ $assignment->total_skor }}</strong>
                                            @else
                                                {{ $assignment->persentase_benar }}%
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($assignment->status == 'completed')
                                                <span class="badge badge-success">Selesai</span>
                                            @else
                                                <span class="badge badge-warning">Belum</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .bg-light { background-color: #f8f9fc !important; }
    .badge { font-weight: 600; border-radius: 4px; }
    .italic { font-style: italic; }
    .border-left-primary { border-left: 4px solid #4e73df !important; }
    .progress { border-radius: 10px; background-color: #eaecf4; }
</style>
@endsection