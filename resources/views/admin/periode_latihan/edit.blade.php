@extends('layouts.app')

@section('title', 'Edit Periode Latihan')
@section('page_title', 'Edit Periode Latihan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Periode Latihan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.periode_latihan.update', $periode->id_periode) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="font-weight-bold">Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control" value="{{ old('nama_periode', $periode->nama_periode) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Akademik</label>
                        <select name="tahun_akademik" class="form-control" required>
                             @php $now = date('Y') - 2; @endphp
                            @for($i = $now; $i <= $now + 4; $i++)
                                @php $ta = "$i/".($i+1); @endphp
                                <option value="{{ $ta }}" {{ old('tahun_akademik', $periode->tahun_akademik) == $ta ? 'selected' : '' }}>{{ $ta }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', $periode->tanggal_mulai) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $periode->tanggal_selesai) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded border mt-2">
                        <label class="font-weight-bold">Status Periode</label>
                        <select name="status" class="form-control" required>
                            <option value="aktif" {{ $periode->status == 'aktif' ? 'selected' : '' }}>Aktif (Sedang Berlangsung)</option>
                            <option value="mendatang" {{ $periode->status == 'mendatang' ? 'selected' : '' }}>Mendatang (Belum Mulai)</option>
                            <option value="selesai" {{ $periode->status == 'selesai' ? 'selected' : '' }}>Selesai (Sudah Berakhir)</option>
                        </select>
                    </div>

                    <div class="form-group text-right mt-4">
                        <a href="{{ route('admin.periode_latihan.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-success px-4 font-weight-bold"><i class="fas fa-save mr-1"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection