@extends('layouts.app')

@section('title', 'Detail Presensi Sesi')
@section('page_title', 'Detail Presensi')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong>Perhatian!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Sesi: {{ $latihan->nama_sesi }}</h4>
                <div class="d-flex gap-2">
                    @if(optional(Auth::user()->userRole)->peran == 'admin' || optional(Auth::user()->userRole)->peran == 'divisi_keanggotaan')
                        <a href="{{ route('admin.presensi.create-bulk', $latihan->id_sesi) }}" class="btn btn-primary" style="border-radius: 0.25rem !important;">
                            <i class="fas fa-plus mr-1"></i> Isi Presensi
                        </a>
                    @endif
                    <a href="{{ url()->previous() }}" class="btn btn-secondary" style="border-radius: 0.25rem !important;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- Ringkasan Informasi Sesi --}}
                <div class="row mb-4">
                    <div class="col-md-3">
                        <strong>Tanggal:</strong>
                        <p>{{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Waktu:</strong>
                        <p>{{ \Carbon\Carbon::parse($latihan->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($latihan->waktu_selesai)->format('H:i') }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Lokasi:</strong>
                        <p>{{ $latihan->lokasi }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Jenis Sesi:</strong>
                        <p><span class="badge badge-primary">{{ ucfirst($latihan->jenis_sesi) }}</span></p>
                    </div>
                </div>

                <hr>

                {{-- Tabel Daftar Kehadiran --}}
                <h5 class="mb-3">Daftar Kehadiran Trainee</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama Trainee</th>
                                <th>Status</th>
                                <th>Keterangan/Alasan</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latihan->presensi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->trainee->user->name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $item->trainee->nrp ?? '-' }}</small>
                                </td>
                                <td>
                                    @php
                                        $color = [
                                            'hadir' => 'success',
                                            'izin'  => 'warning',
                                            'sakit' => 'info',
                                            'alpha' => 'danger'
                                        ][$item->status_kehadiran] ?? 'secondary';
                                    @endphp
                                    <span class="badge badge-{{ $color }}">
                                        {{ $item->status_kehadiran ? ucfirst($item->status_kehadiran) : 'Belum' }}
                                    </span>
                                </td>
                                <td>{{ $item->alasan_ketidakhadiran ?? '-' }}</td>
                                <td>
                                    @if(optional(Auth::user()->userRole)->peran == 'admin' || optional(Auth::user()->userRole)->peran == 'divisi_keanggotaan')
                                        <a href="{{ route('admin.presensi.edit', $item->id_kehadiran) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.presensi.destroy', $item->id_kehadiran) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data presensi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data presensi untuk sesi ini. <br>
                                    @if(optional(Auth::user()->userRole)->peran == 'admin' || optional(Auth::user()->userRole)->peran == 'divisi_keanggotaan')
                                        <a href="{{ route('admin.presensi.create-bulk', $latihan->id_sesi) }}" class="btn btn-primary btn-sm mt-2">Isi Presensi Sekarang</a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection