@extends('layouts.app')

@section('title', 'Edit Data Trainee')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h4 class="mb-0 text-primary"><i class="fas fa-user-edit mr-2"></i>Edit Data Trainee</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.anggota.update_trainee', $trainee->id_trainee) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                  
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light" 
                               value="{{ $trainee->name ?? '-' }}" readonly>
                        <small class="text-info">Info: Nama lengkap dikelola melalui data pendaftaran pusat.</small>
                    </div>

                    <div class="row">
                
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="font-weight-bold">Jenis Suara <span class="text-danger">*</span></label>
                                <select name="jenis_suara" class="form-control @error('jenis_suara') is-invalid @enderror" required>
                                    <option value="">-- Pilih Jenis Suara --</option>
                                    <option value="Sopran" {{ old('jenis_suara', $trainee->jenis_suara) == 'Sopran' ? 'selected' : '' }}>Sopran</option>
                                    <option value="Alto" {{ old('jenis_suara', $trainee->jenis_suara) == 'Alto' ? 'selected' : '' }}>Alto</option>
                                    <option value="Tenor" {{ old('jenis_suara', $trainee->jenis_suara) == 'Tenor' ? 'selected' : '' }}>Tenor</option>
                                    <option value="Bass" {{ old('jenis_suara', $trainee->jenis_suara) == 'Bass' ? 'selected' : '' }}>Bass</option>
                                </select>
                                @error('jenis_suara') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

        
                    <div class="form-group">
                        <label class="font-weight-bold">Kelompok Belajar (Klasifikasi) <span class="text-danger">*</span></label>
                        <select name="id_klasifikasi" class="form-control @error('id_klasifikasi') is-invalid @enderror" required>
                            <option value="">-- Pilih Kelompok (Allegro/Adagio/dsb.) --</option>
                            @foreach($klasifikasis as $klasifikasi)
                                <option value="{{ $klasifikasi->id_klasifikasi }}" 
                                    {{ old('id_klasifikasi', $trainee->id_klasifikasi) == $klasifikasi->id_klasifikasi ? 'selected' : '' }}>
                                    {{ $klasifikasi->nama_klasifikasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_klasifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    
                    <div class="form-group">
                        <label class="font-weight-bold">Status Keaktifan <span class="text-danger">*</span></label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="aktif" {{ old('status', $trainee->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $trainee->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr>
                    <div class="form-group text-right">
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection