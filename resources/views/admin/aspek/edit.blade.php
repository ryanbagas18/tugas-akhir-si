@extends('layouts.app')

@section('title', 'Edit Aspek')
@section('page_title', 'Edit Aspek Penilaian')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 ">
        <div class="card shadow">
            <div class="card-header">
                <h4>Form Edit Aspek</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.aspek.update', $aspek->id_aspek) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- DROPDOWN KATEGORI --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Kategori Penilaian</label>
                        <select name="id_kategori_penilaian" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori_penilaian }}" 
                                    {{ $aspek->id_kategori_penilaian == $k->id_kategori_penilaian ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Aspek</label>
                        <input type="text" name="nama_aspek" class="form-control" value="{{ $aspek->nama_aspek }}" required>
                    </div>

                    <div class="form-group">
                        <div class="control-label font-weight-bold mb-2">Tipe Penilaian</div>
                        <label class="custom-switch mt-2 pl-0">
                            @php
                                $isDeskriptif = ($aspek->bobot == 0 && $aspek->nilai_maksimal == 0);
                            @endphp
                            
                            <input type="checkbox" name="is_deskriptif" id="chkDeskriptifEdit" class="custom-switch-input" {{ $isDeskriptif ? 'checked' : '' }}>
                            <span class="custom-switch-indicator"></span>
                            <span class="custom-switch-description">
                                <strong>Hanya Deskripsi/Catatan</strong> <br>
                                <small class="text-muted">Ubah switch ini untuk mengganti tipe penilaian (Angka <-> Teks)</small>
                            </span>
                        </label>
                    </div>

                    <div id="containerAngkaEdit">
                        <div class="form-group">
                            <label>Nilai Maksimal (Skor Tertinggi)</label>
                            <input type="number" name="nilai_maksimal" class="form-control" value="{{ $aspek->nilai_maksimal == 0 ? 100 : $aspek->nilai_maksimal }}" min="1">
                        </div>
                        <div class="form-group">
                            <label>Bobot (%)</label>
                            <div class="input-group">
                                <input type="number" step="1" name="bobot" class="form-control" value="{{ number_format($aspek->bobot * 100, 0) }}" min="0" max="100">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" style="height: 100px">{{ $aspek->deskripsi }}</textarea>
                    </div>

                    <div class="form-group mt-4 text-right">
                        <a href="{{ route('admin.aspek.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection