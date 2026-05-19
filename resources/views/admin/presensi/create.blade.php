@extends('layouts.app')

@section('title', 'Tambah Presensi Trainee')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Tambah Presensi Trainee</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.presensi.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_trainee">Trainee <span class="text-danger">*</span></label>
                                <select name="id_trainee" id="id_trainee" class="form-control" required>
                                    <option value="">Pilih Trainee</option>
                                    @foreach($trainees as $trainee)
                                        <option value="{{ $trainee->id_trainee }}">
                                            {{ $trainee->name ?? 'N/A' }} ({{ $trainee->user->username ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_sesi">Sesi Latihan <span class="text-danger">*</span></label>
                                <select name="id_sesi" id="id_sesi" class="form-control" required>
                                    <option value="">Pilih Sesi Latihan</option>
                                    @foreach($latihans as $latihan)
                                        <option value="{{ $latihan->id_sesi }}">
                                            {{ $latihan->nama_sesi }} - {{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d/m/Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="status_kehadiran">Status Kehadiran <span class="text-danger">*</span></label>
                        <select name="status_kehadiran" id="status_kehadiran" class="form-control" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alasan_ketidakhadiran">Alasan Ketidakhadiran</label>
                        <textarea name="alasan_ketidakhadiran" id="alasan_ketidakhadiran" 
                                 class="form-control" rows="2" 
                                 placeholder="Isi jika berhalangan hadir"></textarea>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan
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