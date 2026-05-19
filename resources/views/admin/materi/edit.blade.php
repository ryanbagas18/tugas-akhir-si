@extends('layouts.app')

@section('title', 'Edit Materi')
@section('page_title', 'Edit Materi Lagu')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h4>Edit Materi</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.materi.update', $materi->id_materi) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Lagu</label>
                        <input type="text" name="judul_lagu" class="form-control" value="{{ old('judul_lagu', $materi->judul_lagu) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Total Bar (Birama)</label>
                        <input type="number" name="total_bars" class="form-control" value="{{ old('total_bars', $materi->total_bars) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Total Halaman</label>
                        <input type="number" name="total_halaman" class="form-control" value="{{ old('total_halaman', $materi->total_halaman) }}">
                    </div>

                    <div class="form-group">
                        <label>Link Partitur (Google Drive)</label>
                        <input type="text" name="file_notasi" class="form-control" 
                               placeholder="Tempel link Google Drive partitur" 
                               value="{{ old('file_notasi', $materi->file_notasi) }}">
                        <small class="text-muted">Contoh: link `gaudeamus-igitur.pdf` atau `IndonesiaRaya.pdf` dari folder Google Drive.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.materi.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


