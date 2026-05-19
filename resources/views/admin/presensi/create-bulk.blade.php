@extends('layouts.app')

@section('title', 'Presensi Massal')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header border-bottom-0">
                    <h4 class="m-0 font-weight-bold text-primary">Input Presensi Massal</h4>
                    <p class="text-muted mb-0">
                        Sesi: <strong>{{ $latihan->nama_sesi }}</strong> 
                        ({{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d F Y') }})
                    </p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.presensi.store-bulk', $latihan->id_sesi) }}" method="POST">
                        @csrf
                        
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 5%">#</th>
                                        <th style="width: 30%">Nama Trainee</th>
                                        <th style="width: 25%">Status Kehadiran</th>
                                        <th>Keterangan (Opsional)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trainees as $index => $trainee)
                                        @php
                                            $current = $existingPresensi[$trainee->id_trainee] ?? null;
                                            $status = $current ? $current->status_kehadiran : null;
                                            $ket = $current ? $current->alasan_ketidakhadiran : '';
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="font-weight-bold">{{ $trainee->name }}</span>
                                                <br>
                                                <small class="text-muted">{{ $trainee->user->username ?? '-' }}</small>
                                              
                                                <input type="hidden" name="presensi[{{ $index }}][id_trainee]" value="{{ $trainee->id_trainee }}">
                                            </td>
                                            <td>
                                                <div class="form-group mb-0">
                                                    <select name="presensi[{{ $index }}][status_kehadiran]" class="form-control form-control-sm">
                                                        <option value="">-- Pilih Status --</option>
                                                        <option value="hadir" {{ $status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                        <option value="izin" {{ $status == 'izin' ? 'selected' : '' }}>Izin</option>
                                                        <option value="sakit" {{ $status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                        <option value="alpha" {{ $status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="presensi[{{ $index }}][keterangan]" 
                                                       class="form-control form-control-sm" 
                                                       value="{{ $ket }}" 
                                                       placeholder="Contoh: Izin pulang cepat...">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group mt-4 text-right">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary ml-2">
                                <i class="fas fa-save mr-1"></i> Simpan Semua Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection