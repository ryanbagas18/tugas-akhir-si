@extends('layouts.app')

@section('title', 'Edit Periode')
@section('page_title', 'Edit Periode Audisi')

@section('content')
<div class="row">
    <div class="col-md-8">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <strong>Gagal Validasi Input:</strong>
                <ul class="mb-0 mt-2 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Periode</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.periode.update', $periode->id_periode) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    {{-- Nama Periode --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control @error('nama_periode') is-invalid @enderror" 
                               value="{{ old('nama_periode', $periode->nama_periode) }}" required>
                        @error('nama_periode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tahun Akademik --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Akademik</label>
                        <input type="text" 
                            name="tahun_akademik" 
                            class="form-control @error('tahun_akademik') is-invalid @enderror" 
                            placeholder="Contoh: 2025/2026" 
                            value="{{ old('tahun_akademik', $periode->tahun_akademik) }}" required>
                        @error('tahun_akademik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

        
                    <div class="row">
                        <div class="col-md-6">
                            {{-- Tanggal Mulai --}}
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                        value="{{ old('tanggal_mulai', $periode->tanggal_mulai) }}" required>
                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- Tanggal Selesai --}}
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                        value="{{ old('tanggal_selesai', $periode->tanggal_selesai) }}" required>
                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded border mt-2">
                        <label class="font-weight-bold">Status Periode</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                            @php
                                $statuses = [
                                    'aktif' => 'Aktif (Sedang Berlangsung)',
                                    'mendatang' => 'Mendatang (Belum Mulai)',
                                    'selesai' => 'Selesai (Sudah Berakhir)'
                                ];
                            @endphp
                            
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $periode->status) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                    @if($value == 'aktif')
                                        @if($periode->status == 'aktif') (Saat Ini Aktif) @endif
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-exclamation-triangle text-warning mr-1"></i> 
                            Jika periode ini disetel ke **Aktif**, pastikan Anda telah menonaktifkan periode lain secara manual untuk mencegah konflik pendaftaran.
                        </small>
                         @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group text-right mt-4">
                        <a href="{{ route('admin.periode.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        
                        <button type="submit" class="btn btn-success px-4 font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Update Perubahan
                        </button>
                        
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
