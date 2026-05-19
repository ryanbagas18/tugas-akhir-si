@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page_title', 'Edit Jadwal Audisi')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h4>Edit Jadwal Audisi</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Periode</label>
                        <select name="id_periode" class="form-control">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id_periode }}" {{ $p->id_periode == $jadwal->id_periode ? 'selected' : '' }}>
                                    {{ $p->nama_periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal_audisi" class="form-control" value="{{ old('tanggal_audisi', $jadwal->tanggal_audisi) }}" required>
                        <small class="form-text text-muted">Format: DD/MM/YYYY (Contoh: 23/01/2026)</small>
                    </div>

                    <div class="row">
                        <div class="col-6 form-group">
                            <label>Mulai</label>
                            <input type="time" name="waktu_mulai" class="form-control" value="{{ old('waktu_mulai', $jadwal->waktu_mulai) }}" required>
                        </div>
                        <div class="col-6 form-group">
                            <label>Selesai</label>
                            <input type="time" name="waktu_selesai" class="form-control" value="{{ old('waktu_selesai', $jadwal->waktu_selesai) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kuota Maksimal</label>
                        <input type="number" name="slot_maksimal" class="form-control" value="{{ old('slot_maksimal', $jadwal->slot_maksimal) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $jadwal->lokasi) }}" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.periode.index') }}" class="btn btn-light">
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


