@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('page_title', 'Tambah Anggota')

@section('content')
<div class="row">
    <div class="col-12 col-md-10">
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
                <h4 class="mb-0">Tambah Anggota Baru</h4>
            
            </div>
            <div class="card-body">
                <form action="{{ route('admin.anggota.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NRP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nrp" value="{{ old('nrp') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Suara <span class="text-danger">*</span></label>
                                <select class="form-control" name="jenis_suara" required>
                                    <option value="">Pilih Jenis Suara</option>
                                    <option value="Sopran" {{ old('jenis_suara') == 'Sopran' ? 'selected' : '' }}>Sopran</option>
                                    <option value="Alto" {{ old('jenis_suara') == 'Alto' ? 'selected' : '' }}>Alto</option>
                                    <option value="Tenor" {{ old('jenis_suara') == 'Tenor' ? 'selected' : '' }}>Tenor</option>
                                    <option value="Bass" {{ old('jenis_suara') == 'Bass' ? 'selected' : '' }}>Bass</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Fakultas <span class="text-danger">*</span></label>
                                <select class="form-control" name="fakultas" required>
                                    <option value="">Pilih Fakultas</option>
                                    <option value="Teknik" {{ old('fakultas') == 'Teknik' ? 'selected' : '' }}>Teknik</option>
                                    <option value="Psikologi" {{ old('fakultas') == 'Psikologi' ? 'selected' : '' }}>Psikologi</option>
                                    <option value="Teknobiologi" {{ old('fakultas') == 'Teknobiologi' ? 'selected' : '' }}>Teknobiologi</option>
                                    <option value="Bisnis dan Ekonomika" {{ old('fakultas') == 'Bisnis dan Ekonomika' ? 'selected' : '' }}>Bisnis dan Ekonomika</option>
                                    <option value="Hukum" {{ old('fakultas') == 'Hukum' ? 'selected' : '' }}>Hukum</option>
                                    <option value="Farmasi" {{ old('fakultas') == 'Farmasi' ? 'selected' : '' }}>Farmasi</option>
                                    <option value="Industri Kreatif" {{ old('fakultas') == 'Industri Kreatif' ? 'selected' : '' }}>Industri Kreatif</option>
                                    <option value="Kedokteran" {{ old('fakultas') == 'Kedokteran' ? 'selected' : '' }}>Kedokteran</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Pengalaman Musik <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="pengalaman_musik" rows="3" required>{{ old('pengalaman_musik') }}</textarea>
                                <small class="form-text text-muted">Jelaskan pengalaman musik yang dimiliki</small>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Bergabung <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', date('Y-m-d')) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Status Keanggotaan <span class="text-danger">*</span></label>
                                <select class="form-control" name="status_keanggotaan" required>
                                    <option value="">Pilih Status</option>
                                    <option value="anggota_aktif" {{ old('status_keanggotaan') == 'anggota_aktif' ? 'selected' : '' }}>Anggota Aktif</option>
                                    <option value="alumni" {{ old('status_keanggotaan') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                                    <option value="pengurus" {{ old('status_keanggotaan') == 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Peran <span class="text-danger">*</span></label>
                                <select class="form-control" name="id_role" required>
                                    <option value="">Pilih Peran</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id_role }}" {{ old('id_role') == $role->id_role ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $role->peran)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mb-4">
                        <small><i class="fas fa-info-circle mr-2"></i>Akun login akan dibuat secara otomatis dengan username NRP dan password sementara.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan Data Anggota
                    </button>
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
