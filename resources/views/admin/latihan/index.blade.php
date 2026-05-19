@extends('layouts.app')

@section('title', 'Jadwal Latihan')
@section('page_title', 'Manajemen Jadwal Latihan')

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
            @if(auth()->user()->isAdmin() || auth()->user()->isDivisiPelatihan())
                <a href="{{ route('admin.periode_latihan.index') }}" class="btn btn-info shadow-sm float-left px-4">
                    <i class="fas fa-calendar-alt mr-2"></i> Kelola Periode
                </a>

                <a href="{{ route('admin.latihan.create') }}" class="btn btn-primary shadow-sm float-right px-4">
                    <i class="fas fa-plus mr-2"></i> Buat Sesi Latihan
                </a>
            @endif
        </div>

        {{-- LOOPING PERIODE (PARENT) --}}
        @forelse($periodes as $periode)
        <div class="card shadow mb-4 
            @if($periode->status == 'aktif') border-top-success
            @elseif($periode->status == 'selesai') border-top-secondary
            @else border-top-primary 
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
                                <th style="width: 25%">Nama Sesi & Waktu</th>
                                <th>Jenis</th>
                                <th>Lokasi</th>
                                <th>Kehadiran Pelatih</th>
                                <th>Target</th>
                                <th style="width: 25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periode->latihans as $latihan)
                            <tr>
                                <td>
                                    <span class="font-weight-bold text-dark">{{ $latihan->nama_sesi }}</span>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-day mr-1"></i> {{ $latihan->tanggal_sesi ? \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d M Y') : '-' }} &nbsp;
                                        <i class="fas fa-clock mr-1"></i> {{ $latihan->waktu_mulai ? \Carbon\Carbon::parse($latihan->waktu_mulai)->format('H:i') : '-' }} 
                                        -
                                        {{ $latihan->waktu_selesai ? \Carbon\Carbon::parse($latihan->waktu_selesai)->format('H:i') : '-' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="text-uppercase small font-weight-bold text-primary">{{ $latihan->jenis_sesi }}</span>
                                </td>
                                <td>
                                    <div>{{ $latihan->lokasi }}</div>
                                </td>

                                

                                <td class="text-center">
                                    @if ($latihan->kehadiran_pelatih ?? true)
                                        <span class="text-success">Hadir</span>
                                    @else
                                        <span class="text-danger">Tidak Hadir</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-light border">{{ $latihan->targets->count() }} Target</span>
                                </td>

                                <td class="vertical-middle">
                                    <div class="d-flex align-items-center">
                                        
                                        <a href="{{ route('admin.latihan.show', $latihan->id_sesi) }}" 
                                        class="btn btn-outline-primary btn-sm badge-pill px-3 mr-2" style="border-radius: 0.25rem !important;">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a 
                                        href="{{ route('admin.target.index', $latihan->id_sesi) }}"
                                        class="btn btn-outline-primary btn-sm badge-pill px-3 mr-2" style="border-radius: 0.25rem !important;">
                                            <i class="fas fa-bullseye fa-fw mr-2"></i> Target
                                        </a>

                                        
                                        
                                        <div class="dropdown d-inline">
                                            <button class="btn btn-light btn-sm border rounded-pill px-3 dropdown-toggle" 
                                                    style="border-radius: 4px !important;"
                                                    type="button" data-toggle="dropdown">
                                                 Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right shadow-sm">

                                                <a class="dropdown-item" href="{{ route('admin.presensi.show', $latihan->id_sesi) }}">
                                                    <i class="fas fa-user-check fa-fw mr-2"></i> Presensi
                                                </a>

                                                @if(auth()->user()->isAdmin() || auth()->user()->isDivisiPelatihan())
                                                    <a class="dropdown-item" href="{{ route('admin.latihan.edit', $latihan->id_sesi) }}">
                                                        <i class="fas fa-edit fa-fw mr-2"></i> Edit
                                                    </a>

                                                    <div class="dropdown-divider"></div>

                                                    <form action="{{ route('admin.latihan.destroy', $latihan->id_sesi) }}" 
                                                        method="POST" 
                                                        onsubmit="return confirm('Yakin ingin menghapus sesi latihan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger font-weight-bold">
                                                            <i class="fas fa-trash fa-fw mr-2"></i> Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted font-italic">
                                    Belum ada sesi latihan di periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="empty-state">
                <div class="empty-state-icon bg-light p-4 rounded-circle mb-3 d-inline-block">
                    <i class="fas fa-calendar-times fa-3x text-muted"></i>
                </div>
                <h4>Belum ada Periode Latihan</h4>
                <p class="text-muted">Sesi latihan hanya bisa dibuat setelah periode tersedia.</p>
                @if(auth()->user()->isAdmin() || auth()->user()->isDivisiPelatihan())
                    <a href="{{ route('admin.periode_latihan.index') }}" class="btn btn-primary mt-3">Kelola Periode</a>
                @endif
            </div>
        </div>
        @endforelse

    </div>
</div>
@endsection