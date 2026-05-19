@extends('layouts.app')

@section('title', 'Edit Progres Target')
@section('page_title', 'Edit Progres Target')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.progress.show', [$target->id_target, $progress->id_progress]) }}" class="btn btn-sm btn-light">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.progress.update', [$target->id_target, $progress->id_progress]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Birama Start Realisasi <span class="text-danger">*</span></label>
                        <input type="number" min="1" name="birama_start_realisasi" class="form-control @error('birama_start_realisasi') is-invalid @enderror" value="{{ old('birama_start_realisasi', $progress->birama_start_realisasi) }}" required>
                        @error('birama_start_realisasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Birama End Realisasi <span class="text-danger">*</span></label>
                        <input type="number" min="1" name="birama_end_realisasi" class="form-control @error('birama_end_realisasi') is-invalid @enderror" value="{{ old('birama_end_realisasi', $progress->birama_end_realisasi) }}" required>
                        @error('birama_end_realisasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            

                <div class="form-group">
                    <label>Catatan Pelatih</label>
                    <textarea name="catatan_pelatih" rows="4" class="form-control @error('catatan_pelatih') is-invalid @enderror">{{ old('catatan_pelatih', $progress->catatan_pelatih) }}</textarea>
                    @error('catatan_pelatih')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="{{ route('admin.progress.show', [$target->id_target, $progress->id_progress]) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection