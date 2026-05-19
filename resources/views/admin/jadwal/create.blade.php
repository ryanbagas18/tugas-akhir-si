@extends('layouts.app')

@section('title', 'Buka Slot Jadwal')
@section('page_title', 'Buka Slot Jadwal Audisi')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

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
                <h4 class="mb-0">Buka Slot Baru</h4>
                
            </div>

            <div class="card-body">
                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf

                    {{-- Hidden field for periode ID from controller --}}
                    <input type="hidden" name="id_periode" value="{{ $periode->id_periode }}" required>

                    <div class="form-group">
                        <label>Periode</label>
                        <div class="form-control-plaintext">
                            <div>
                                <strong>{{ $periode->nama_periode }}</strong>
                                @if($periode->status == 'aktif')
                                    <span class="badge badge-success ml-2">AKTIF</span>
                                @elseif($periode->status == 'mendatang')
                                    <span class="badge badge-info ml-2">MENDATANG</span>
                                @else
                                    <span class="badge badge-secondary ml-2">SELESAI</span>
                                @endif
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    <strong>Range Periode:</strong> 
                                    {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d/m/Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Audisi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_audisi" class="form-control" value="{{ old('tanggal_audisi') }}" required>
                        <small class="form-text text-muted">Format: DD/MM/YYYY (Contoh: 23/01/2026)</small>
                    </div>

                    <div class="row">
                        <div class="col-6 form-group">
                            <label>Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="waktu_mulai" class="form-control" value="{{ old('waktu_mulai') }}" required>
                        </div>
                        <div class="col-6 form-group">
                            <label>Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="waktu_selesai" class="form-control" value="{{ old('waktu_selesai') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kuota Peserta <span class="text-danger">*</span></label>
                        <input type="number" name="slot_maksimal" class="form-control" value="{{ old('slot_maksimal', 10) }}" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi / Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Student Centre Lt. 4" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    <a href="{{ route('admin.periode.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
