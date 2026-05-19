@extends('layouts.app')

@section('title', 'Tambah Kategori Penilaian')
@section('page_title', 'Tambah Kategori Penilaian')

@section('content')
<div class="row">
    <div class="col-12 col-md-6">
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Tambah Kategori</h4>     
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}" required>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="chkButuhLagu" name="butuh_judul_lagu" value="1" {{ old('butuh_judul_lagu') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="chkButuhLagu">Membutuhkan Judul Lagu</label>
                        </div>
                        <small class="text-muted">Centang jika pada kategori ini peserta harus menyanyikan/menampilkan satu lagu.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    
                    <a href="{{ route('admin.aspek.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
