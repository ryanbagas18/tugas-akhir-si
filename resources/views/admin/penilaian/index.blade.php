@extends('layouts.app')

@section('title', 'Penilaian Audisi')
@section('page_title', 'Daftar Jadwal Audisi Aktif')

@section('content')
<div class="row">
    <div class="col-12">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i> <strong>Perhatian!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <strong>Gagal Validasi Input:</strong>
                <ul class="mb-0 mt-2 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- SEARCH BAR --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('admin.penilaian.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0" name="search" placeholder="Cari Nama Peserta atau NRP..." value="{{ $keyword ?? '' }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                            @if($keyword)
                                <a href="{{ route('admin.penilaian.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>
                <small class="text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i> Gunakan pencarian untuk langsung membuka form penilaian peserta.
                </small>
            </div>
        </div>

        {{-- HASIL PENCARIAN --}}
        @if($keyword)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Hasil Pencarian: "{{ $keyword }}"</h6>
                </div>
                <div class="card-body">
                    @if(isset($searchResults) && $searchResults->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead">
                                    <tr>
                                        <th>NRP</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jadwal / Periode</th>
                                        <th>Status Nilai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($searchResults as $result)
                                    <tr>
                                        <td>{{ $result->user->username }}</td>
                                        <td>{{ $result->user->name ?? '-' }}</td>
                                        <td>
                                            @if($result->jadwalAudisi)
                                                <small class="text-muted font-weight-bold">
                                                    {{ $result->jadwalAudisi->periode->nama_periode ?? 'Periode Umum' }}
                                                </small><br>
                                                {{ \Carbon\Carbon::parse($result->jadwalAudisi->tanggal_audisi)->format('d M Y') }}
                                            @else
                                                <span class="text-danger font-weight-bold">Belum Booking</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($result->nilai_akhir)
                                                <span class="badge badge-success">Nilai: {{ $result->nilai_akhir }}</span>
                                            @else
                                                <span class="badge badge-warning">Belum Dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($result->id_jadwal)
                                                <a href="{{ route('admin.penilaian.form', [$result->id_jadwal, $result->id_trainee]) }}" class="btn btn-sm btn-primary px-3">
                                                    <i class="fas fa-edit"></i> Buka Nilai
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center p-4">
                            <p class="text-muted">Peserta tidak ditemukan.</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @forelse($periodes as $periode)
        <div class="card shadow mb-4 border-top-success">
            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt mr-2"></i> {{ $periode->nama_periode }}
                    <small class="text-muted ml-2">({{ $periode->tahun_akademik ?? 'Periode Umum' }})</small>
                    
                    <span class="badge badge-success ml-3 px-3 py-1 shadow-sm">
                         AKTIF
                    </span>
                </h6>
                <span class="badge badge-info">{{ $periode->jadwalAudisis->count() }} Sesi</span>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 20%">Tanggal</th>
                                <th style="width: 20%">Jam</th>
                                <th>Lokasi</th>
                                <th style="width: 15%">Peserta</th>
                                <th style="width: 30%">Aksi</th> 
                        </thead>
                        <tbody>
                            @forelse($periode->jadwalAudisis as $j)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($j->tanggal_audisi)->translatedFormat('d F Y') }}
                                    @if(isset($j->judul_jadwal))
                                        <br><small class="text-info font-weight-bold">{{ $j->judul_jadwal }}</small>
                                    @endif
                                </td>
                                <td>{{ substr($j->waktu_mulai,0,5) }} - {{ substr($j->waktu_selesai,0,5) }} WIB</td>
                                <td>{{ $j->lokasi }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $j->trainees_count ?? 0 }} Peserta</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.penilaian.show', $j->id_jadwal) }}" 
                                        class="btn btn-outline-info btn-sm badge-pill px-3" style="border-radius: 4px;">
                                        Lihat Peserta
                                    </a>

                                    @if(in_array(optional(Auth::user()->userRole)->peran, ['admin', 'divisi_pelatihan']))
                                        <a href="{{ route('admin.penilaian.saw_periode', ['id_periode' => $periode->id_periode]) }}" 
                                            class="btn btn-outline-success btn-sm badge-pill px-3" style="border-radius: 4px;">
                                            Ranking SAW
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted font-italic py-3">
                                    Belum ada slot audisi untuk periode ini.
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
            Tidak ada periode audisi yang aktif saat ini.
        </div>
        @endforelse

    </div>
</div>
@endsection