@extends('layouts.app')

@section('title', 'Edit Sesi Latihan & Target')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="m-0 font-weight-bold text-primary">Edit Sesi Latihan</h4>
                    <a href="{{ route('admin.latihan.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 4px;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible show fade shadow-sm">
                            <div class="alert-body">
                                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                            </div>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.latihan.update', $latihan->id_sesi) }}" method="POST" id="latihanForm">
                        @csrf
                        @method('PUT')
                        
                        {{-- 1. INFORMASI SESI --}}
                        <h6 class="text-primary mb-3"><i class="fas fa-info-circle mr-1"></i> Informasi Sesi</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Nama Sesi <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_sesi" class="form-control" value="{{ old('nama_sesi', $latihan->nama_sesi) }}" placeholder="Contoh: Latihan Gabungan" required>
                                </div>

                                <div class="form-group">
                                    <label>Periode Latihan <span class="text-danger">*</span></label>
                                    <select name="id_periode" class="form-control" required>
                                        <option value="">-- Pilih Periode --</option>
                                        @foreach($periodes as $p)
                                            <option value="{{ $p->id_periode }}" {{ old('id_periode', $latihan->id_periode) == $p->id_periode ? 'selected' : '' }}>
                                                {{ $p->nama_periode }} ({{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Tanggal <span class="text-danger">*</span></label>
                                        <input type="date" name="tanggal_sesi" class="form-control" value="{{ old('tanggal_sesi', $latihan->tanggal_sesi->format('Y-m-d')) }}" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="kehadiranPelatihSwitch" name="kehadiran_pelatih" value="1" {{ old('kehadiran_pelatih', $latihan->kehadiran_pelatih) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="kehadiranPelatihSwitch">Pelatih Hadir</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>Waktu Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="waktu_mulai" class="form-control" value="{{ old('waktu_mulai', $latihan->waktu_mulai->format('H:i')) }}" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Waktu Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="waktu_selesai" class="form-control" value="{{ old('waktu_selesai', $latihan->waktu_selesai->format('H:i')) }}" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Lokasi <span class="text-danger">*</span></label>
                                <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $latihan->lokasi) }}" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Jenis Sesi <span class="text-danger">*</span></label>
                                <select name="jenis_sesi" class="form-control" required>
                                    @foreach(['reguler', 'tambahan', 'teori', 'camp', 'konser'] as $jenis)
                                        <option value="{{ $jenis }}" {{ old('jenis_sesi', $latihan->jenis_sesi) == $jenis ? 'selected' : '' }}>{{ ucfirst($jenis) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        {{--  KLASIFIKASI --}}
                        <h6 class="text-primary mb-3"><i class="fas fa-users mr-1"></i> Kelompok Klasifikasi</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Klasifikasi <span class="text-danger">*</span></label>
                                    <small class="text-muted d-block mb-2">Pilih Kelompok klasifikasi yang akan mengikuti sesi latihan ini</small>
                                    
                                    <div class="border rounded p-3 bg-light">
                                        @php
                                            $klasifikasis = \App\Models\Klasifikasi::orderBy('urutan_level')->get();
                                            $selectedKlasifikasis = $latihan->klasifikasis->pluck('id_klasifikasi')->toArray();
                                        @endphp
                                        @foreach($klasifikasis as $klasifikasi)
                                            <div class="custom-control custom-checkbox mb-2">
                                                <input type="checkbox" class="custom-control-input" 
                                                       id="checkKlasifikasi{{ $klasifikasi->id_klasifikasi }}" 
                                                       name="klasifikasis[]" 
                                                       value="{{ $klasifikasi->id_klasifikasi }}"
                                                       {{ in_array($klasifikasi->id_klasifikasi, $selectedKlasifikasis) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="checkKlasifikasi{{ $klasifikasi->id_klasifikasi }}">
                                                    {{ $klasifikasi->nama_klasifikasi }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Pilih klasifikasi yang diinginkan untuk sesi latihan ini.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-light">
                            Target latihan dikelola setelah sesi tersimpan.
                        </div>

                        <div class="form-group text-right mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-success px-4 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


