@extends('layouts.app')

@section('title', 'Tambah Periode Latihan')
@section('page_title', 'Buat Periode Latihan Baru')

@section('content')
<div class="row">
    <div class="col-md-10">
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><strong>Gagal:</strong> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Formulir Periode Latihan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.periode_latihan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="jenis_periode" value="latihan">

                    {{-- NAMA & TAHUN --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Nama Periode Latihan</label>
                                <input type="text" name="nama_periode" class="form-control @error('nama_periode') is-invalid @enderror" placeholder="Contoh: Semester Ganjil 2025/2026" value="{{ old('nama_periode') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tahun Akademik</label>
                                <input type="text" name="tahun_akademik" class="form-control @error('tahun_akademik') is-invalid @enderror" placeholder="Contoh: 2025/2026" value="{{ old('tahun_akademik') }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- TANGGAL MULAI & SELESAI --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai') }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- STATUS SWITCH --}}
                    <div class="form-group bg-light p-3 border mt-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="statusSwitch" name="status" value="aktif">
                            <label class="custom-control-label font-weight-bold text-primary" for="statusSwitch">Set Sebagai Periode AKTIF</label>
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-info-circle"></i> Jika dicentang, periode aktif sebelumnya akan otomatis dinonaktifkan.
                        </small>
                    </div>

                    <div class="form-group text-right mt-4">
                        <a href="{{ route('admin.periode_latihan.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection