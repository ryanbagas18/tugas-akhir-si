@extends('layouts.app')

@section('title', 'Detail Slot Audisi')
@section('page_title', 'Detail Slot Audisi')

@section('content')
<div class="row">
    <div class="col-12">
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.periode.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-edit"></i> Edit Jadwal   
                </a>
            </div>

            
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6 class="text-muted">Periode</h6>
                        <p class="mb-0">{{ optional($jadwal->periode)->nama_periode ?? '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted">Tanggal & Waktu</h6>
                        <p class="mb-0">
                            {{ \Carbon\Carbon::parse($jadwal->tanggal_audisi)->translatedFormat('l, d F Y') }}<br>
                            {{ substr($jadwal->waktu_mulai,0,5) }} - {{ substr($jadwal->waktu_selesai,0,5) }}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted">Lokasi</h6>
                        <p class="mb-0">{{ $jadwal->lokasi }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="alert alert-info mb-0 text-center">
                            <small>Kuota Maksimal</small><br>
                            <strong>{{ $jadwal->slot_maksimal }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-success mb-0 text-center">
                            <small>Terisi</small><br>
                            <strong>{{ $jumlahTrainee }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-warning mb-0 text-center">
                            <small>Sisa Slot</small><br>
                            <strong>{{ $slotKosong }}</strong>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3">Daftar Trainee Terdaftar</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Nama Trainee</th>
                                <th>Email</th>
                                <th>Status Trainee</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwal->trainees as $index => $t)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ optional($t->user->pendaftaran)->nama_lengkap ?? optional($t->user)->username }}
                                    </td>
                                    <td>{{ optional($t->user->pendaftaran)->email ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-light text-{{ $t->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($t->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.jadwal.remove_trainee', ['id_jadwal' => $jadwal->id_jadwal, 'id_trainee' => $t->id_trainee]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Yakin ingin menghapus {{ optional($t->user->pendaftaran)->nama_lengkap }} dari jadwal ini? Trainee harus mendaftar ulang jika dihapus.')">
                                                <i class="fas fa-times"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-user-slash mb-2" style="font-size: 20px;"></i><br>
                                        Belum ada trainee yang mendaftar di slot ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection