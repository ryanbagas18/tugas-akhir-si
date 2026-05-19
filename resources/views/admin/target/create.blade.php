@extends('layouts.app')

@section('title', 'Tambah Target')
@section('page_title', 'Tambah Target')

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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Tambah Target - {{ $latihan->nama_sesi }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.target.store', $latihan->id_sesi) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Materi Lagu <span class="text-danger">*</span></label>
                        <select name="id_materi" class="form-control" required>
                            <option value="">Pilih Materi</option>
                            @foreach($materis as $m)
                                <option value="{{ $m->id_materi }}" {{ old('id_materi') == $m->id_materi ? 'selected' : '' }}>
                                    {{ $m->judul_lagu }} ({{ $m->total_bars }} bars)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_target" class="form-control" required>
                            @foreach(['intonasi','diksi','ritmik','dinamika','makna_lagu'] as $k)
                                <option value="{{ $k }}" {{ old('kategori_target') == $k ? 'selected' : '' }}>
                                    {{ ucfirst($k) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Birama Awal <span class="text-danger">*</span></label>
                                <input type="number" name="birama_start_target" class="form-control" value="{{ old('birama_start_target', 1) }}" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Birama Akhir <span class="text-danger">*</span></label>
                                <input type="number" name="birama_end_target" class="form-control" value="{{ old('birama_end_target', 1) }}" min="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Urutan</label>
                        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 1) }}" min="1">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi_target" class="form-control" value="{{ old('deskripsi_target') }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.target.index', $latihan->id_sesi) }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
