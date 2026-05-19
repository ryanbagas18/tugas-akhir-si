@extends('layouts.app')

@section('title', 'Daftar Sesi Presensi')
@section('page_title', 'Manajemen Presensi Latihan')

@push('styles')
<style>
    .btn-group .btn { margin-right: 4px; border-radius: 4px !important; }
    .badge { font-size: 0.8rem; padding: 0.5em 0.8em; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif

        <div class="clearfix mb-4">
            @if(optional(Auth::user()->userRole)->peran != 'divisi_keanggotaan')
                <a href="{{ route('admin.latihan.index') }}" class="btn btn-primary shadow-sm float-left px-4">
                    <i class="fas fa-calendar-alt mr-2"></i> Lihat Jadwal Latihan
                </a>
            @endif
        </div>

        @forelse($periodes as $periode)
        <div class="card shadow mb-4 
            @if($periode->status == 'aktif') border-top-success
            @elseif($periode->status == 'selesai') border-top-secondary
            else border-top-primary 
            @endif
        ">
            {{-- HEADER PERIODE --}}
            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-layer-group mr-2"></i> {{ $periode->nama_periode }}
                    <small class="text-muted ml-2">({{ $periode->tahun_akademik ?? 'Periode Latihan' }})</small>
                    
                    {{-- STATUS BADGE --}}
                    @if($periode->status == 'aktif')
                        <span class="badge badge-success ml-3 px-3 py-1 shadow-sm"> AKTIF</span>
                    @elseif($periode->status == 'mendatang')
                        <span class="badge badge-primary ml-3 px-3 py-1 shadow-sm">MENDATANG</span>
                    @else
                        <span class="badge badge-secondary ml-3 px-3 py-1 shadow-sm">SELESAI</span>
                    @endif
                </h6>
                <span class="badge badge-info">{{ $periode->latihans->count() }} Sesi</span>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 20%">Nama Sesi</th>
                                <th style="width: 15%">Tanggal</th>
                                <th style="width: 20%">Waktu</th>
                                <th style="width: 20%">Lokasi</th>
                                <th style="width: 15%" class="text-center">Jumlah Hadir</th>
                                <th style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periode->latihans as $latihan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $latihan->nama_sesi }}</td>
                                <td>{{ $latihan->tanggal_sesi ? \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d M Y') : '-' }}</td>
                                <td>
                                    {{ $latihan->waktu_mulai ? \Carbon\Carbon::parse($latihan->waktu_mulai)->format('H:i') : '-' }} - 
                                    {{ $latihan->waktu_selesai ? \Carbon\Carbon::parse($latihan->waktu_selesai)->format('H:i') : '-' }}
                                </td>
                                <td>{{ $latihan->lokasi }}</td>
                                <td class="text-center">
                                    <span class="badge badge-primary">{{ $latihan->presensi_count ?? 0 }} Peserta</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.presensi.show', $latihan->id_sesi) }}" 
                                           class="btn btn-outline-info btn-sm" 
                                           title="Lihat Presensi" style="min-width: 100px;">
                                           Lihat
                                        </a>
                                        @if(optional(Auth::user()->userRole)->peran != 'divisi_pelatihan')
                                            <a href="{{ route('admin.presensi.create-bulk', $latihan->id_sesi) }}" 
                                               class="btn btn-outline-success btn-sm" 
                                               title="Kelola Presensi" style="min-width: 100px;">
                                                <i class="fas fa-users mr-1"></i> Kelola
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted font-italic">
                                    Belum ada sesi latihan untuk periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @empty
        <div class="alert alert-info text-center">
            Tidak ada periode latihan yang tersedia.
        </div>
        @endforelse
    </div>
</div>
@endsection