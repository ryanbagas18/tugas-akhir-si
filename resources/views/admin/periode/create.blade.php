@extends('layouts.app')

@section('title', 'Tambah Periode')
@section('page_title', 'Buat Periode Audisi Baru')

@section('content')
<div class="row">
    @if ($errors->any())
        <div class="col-md-8">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <strong>Gagal Validasi:</strong>
                <ul class="mb-0 mt-2 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    @endif
    
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulir Periode Baru</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.periode.store') }}" method="POST">
                    @csrf

                    {{-- Nama Periode --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control @error('nama_periode') is-invalid @enderror" 
                               placeholder="Contoh: Open Recruitment Batch 1 2025" value="{{ old('nama_periode') }}" required>
                        @error('nama_periode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Akademik</label>
                        <input type="text" 
                            name="tahun_akademik" 
                            class="form-control @error('tahun_akademik') is-invalid @enderror" 
                            placeholder="Contoh: 2025/2026" 
                            value="{{ old('tahun_akademik') }}" required>
                        @error('tahun_akademik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                    {{-- TANGGAL MULAI --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Tanggal Mulai</label>
                            <input type="date" 
                                name="tanggal_mulai" 
                                class="form-control rounded-0 @error('tanggal_mulai') is-invalid @enderror" 
                                value="{{ old('tanggal_mulai') }}" 
                                required>
                            @error('tanggal_mulai')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- TANGGAL SELESAI --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Tanggal Selesai</label>
                            <input type="date" 
                                name="tanggal_selesai" 
                                class="form-control rounded-0 @error('tanggal_selesai') is-invalid @enderror" 
                                value="{{ old('tanggal_selesai') }}" 
                                required>
                            @error('tanggal_selesai')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                    {{-- Status Switch --}}
                    <div class="form-group bg-light p-3 rounded border mt-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="statusSwitch" name="status" value="aktif">
                            <label class="custom-control-label font-weight-bold text-primary" for="statusSwitch">
                                Set Sebagai Periode AKTIF
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-info-circle"></i> Jika dicentang, periode aktif sebelumnya akan otomatis dinonaktifkan.
                        </small>
                    </div>

                    <div class="form-group text-right mt-4">
                        <a href="{{ route('admin.periode.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Periode
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection