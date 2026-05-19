@extends('layouts.app')

@section('title', 'Detail Periode Latihan')
@section('page_title')
    Detail Periode: {{ $periode->nama_periode }}
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('admin.periode_latihan.index') }}" class="btn btn-secondary mb-3 shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
        
        @if(session('success'))
            <div class="alert alert-success shadow-sm mb-4">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger shadow-sm mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- Informasi Periode -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Periode Latihan</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.periode_latihan.edit', $periode->id_periode) }}" class="btn btn-warning btn-sm" style="border-radius: 4px">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Nama Periode</h6>
                            <p class="mb-0"><strong>{{ $periode->nama_periode }}</strong></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Tahun Akademik</h6>
                            <p class="mb-0">{{ $periode->tahun_akademik }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Durasi Periode</h6>
                            <p class="mb-0">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->translatedFormat('d F Y') }} - 
                                {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Status</h6>
                            @if($periode->status === 'aktif')
                                <span class="badge badge-success px-3 py-2">AKTIF</span>
                            @elseif($periode->status === 'mendatang')
                                <span class="badge badge-info px-3 py-2">MENDATANG</span>
                            @else
                                <span class="badge badge-secondary px-3 py-2">SELESAI</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistik -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Periode</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-primary font-weight-bold">{{ $stats['total'] }}</h3>
                            <p class="text-muted mb-0">Total Trainee</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-success font-weight-bold">{{ $stats['trainee_aktif'] }}</h3>
                            <p class="text-muted mb-0">Trainee Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-info font-weight-bold">{{ $stats['trainee_lulus'] }}</h3>
                            <p class="text-muted mb-0">Trainee Lulus</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Daftar Trainee -->
        <div class="card shadow">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Trainee Periode Ini</h6>
            </div>
            <div class="card-body">
                @if($trainees->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="15%">NRP</th>
                                    <th>Nama Lengkap</th>
                                    <th width="15%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Klasifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trainees as $index => $trainee)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-center">{{ $trainee->user->username }}</td>
                                        <td>{{ $trainee->user->name }}</td>
                                        <td class="text-center">
                                            @if($trainee->status === 'aktif')
                                                <span class="badge badge-success">Aktif</span>
                                            @elseif($trainee->status === 'lulus')
                                                <span class="badge badge-info">Lulus</span>
                                            @elseif($trainee->status === 'mengulang')
                                                <span class="badge badge-warning">Mengulang</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $trainee->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $trainee->klasifikasi->nama_klasifikasi ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x mb-3 text-muted"></i>
                        <h5 class="text-muted">Belum ada trainee di periode ini</h5>
                        <p class="text-muted">Trainee akan ditampilkan setelah melalui proses pendaftaran</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection