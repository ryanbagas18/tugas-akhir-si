@extends('layouts.app')

@section('title', 'Tambah Materi')
@section('page_title', 'Tambah Materi Lagu')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 4px;">
                <h4 class="mb-0">Tambah Materi</h4>
                <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary btn-sm" style="border-radius: 4px;">Kembali</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.materi.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Judul Lagu <span class="text-danger">*</span></label>
                        <input type="text" name="judul_lagu" class="form-control" value="{{ old('judul_lagu') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Bar (Birama) <span class="text-danger">*</span></label>
                                <input type="number" name="total_bars" class="form-control" value="{{ old('total_bars') }}" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Halaman</label>
                                <input type="number" name="total_halaman" class="form-control" value="{{ old('total_halaman') }}" min="1">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Link Partitur (Google Drive)</label>
                        <input type="text" name="file_notasi" class="form-control" value="{{ old('file_notasi') }}" placeholder="Tempel link Google Drive partitur (opsional)">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
