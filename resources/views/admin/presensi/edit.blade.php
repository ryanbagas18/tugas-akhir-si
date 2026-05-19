@extends('layouts.app')

@section('title', 'Edit Presensi Trainee')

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
            <div class="card-header">
                <h4 class="mb-0">Edit Presensi Trainee</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.presensi.update', $presensi->id_kehadiran) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Trainee</label>
                                <input type="text" class="form-control" 
                                       value="{{ $presensi->trainee->name ?? 'N/A' }} ({{ $presensi->trainee->user->username ?? 'N/A' }})" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sesi Latihan</label>
                                <input type="text" class="form-control" 
                                       value="{{ $presensi->latihan->nama_sesi ?? 'N/A' }} - {{ \Carbon\Carbon::parse($presensi->latihan->tanggal_sesi)->format('d/m/Y') }}" 
                                       readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="status_kehadiran">Status Kehadiran <span class="text-danger">*</span></label>
                        <select name="status_kehadiran" id="status_kehadiran" class="form-control" required>
                            @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha'] as $key => $value)
                                <option value="{{ $key }}" {{ $presensi->status_kehadiran == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alasan_ketidakhadiran">Alasan Ketidakhadiran</label>
                        <textarea name="alasan_ketidakhadiran" id="alasan_ketidakhadiran" 
                                 class="form-control" rows="2">{{ $presensi->alasan_ketidakhadiran }}</textarea>
                    </div>
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection