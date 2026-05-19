@extends('layouts.app')

@section('title', 'Tambah Realisasi Target')
@section('page_title', 'Tambah Realisasi Target')

@section('content')
<div class="row">
    <div class="col-md-5 mb-3">
        <div class="card shadow h-100 border-left-primary">
            <div class="card-header bg-light">
                <h5 class="mb-0">Data Target (Rencana)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Judul Lagu</th>
                            <td>{{ $target->materi->judul_lagu ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Aspek</th>
                            <td>{{ $target->kategori_target ?? '-' }}</td>
                        </tr>
                        <div class="form-group">
                            <label>Kategori Target</label>
                            <input type="text" class="form-control" value="{{ ucfirst($target->kategori_target) }}" readonly>
                        </div>
                        <tr>
                            <th>Target Birama</th>
                            <td>{{ $target->birama_start_target ?? '-' }} - {{ $target->birama_end_target ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ $target->deskripsi_target ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-7 mb-3">
        <div class="card shadow h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Input Realisasi (Fakta Lapangan)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.progress.store', $target->id_target) }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="birama_start_realisasi">Birama Start Realisasi <span class="text-danger">*</span></label>
                            <input type="number" name="birama_start_realisasi" id="birama_start_realisasi"
                                   class="form-control @error('birama_start_realisasi') is-invalid @enderror"
                                   min="1" value="{{ old('birama_start_realisasi', $target->birama_start_target) }}" required>
                            @error('birama_start_realisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label for="birama_end_realisasi">Birama End Realisasi <span class="text-danger">*</span></label>
                            <input type="number" name="birama_end_realisasi" id="birama_end_realisasi"
                                   class="form-control @error('birama_end_realisasi') is-invalid @enderror"
                                   min="1" value="{{ old('birama_end_realisasi', $target->birama_end_target) }}" required>
                            @error('birama_end_realisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="catatan_pelatih">Catatan Pelatih</label>
                        <textarea name="catatan_pelatih" id="catatan_pelatih" rows="4"
                                  class="form-control @error('catatan_pelatih') is-invalid @enderror">{{ old('catatan_pelatih') }}</textarea>
                        @error('catatan_pelatih')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                  

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.target.index', $target->id_sesi) }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection