@extends('layouts.app')
@section('title', 'Daftar Peserta')
@section('page_title')
    Peserta Audisi: {{ \Carbon\Carbon::parse($jadwal->tanggal_audisi)->format('d M Y') }}
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('admin.penilaian.index') }}" class="btn btn-secondary mb-3 shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Trainee di Jadwal Ini</h6>
                @if(optional(Auth::user()->userRole)->peran == 'divisi_keanggotaan')
                    <span class="badge badge-info"><i class="fas fa-desktop mr-1"></i> Mode Monitoring Antrean</span>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 15%">NRP</th>
                                <th style="width: 25%">Nama Lengkap</th>
                                <th style="width: 25%">Status Nilai</th>
                                <th style="width: 20%">Aksi / Instruksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trainees as $t)
                            <tr>
                                <td>{{ $t->user->username }}</td>
                                <td>{{ $t->user->name ?? '-' }}</td>
                                
                                <td>
                                    @if($t->nilai_akhir)
                                        <span class="badge badge-success px-3 py-2">
                                            <i class="fas fa-check-circle mr-1"></i> Sudah Dinilai ({{ $t->nilai_akhir }})
                                        </span>
                                        <br><small class="text-muted">Kelas: {{ $t->klasifikasi->nama_klasifikasi ?? '-' }}</small>
                                    @else
                                        <span class="badge badge-warning px-3 py-2">
                                            <i class="fas fa-hourglass-half mr-1"></i> Belum Dinilai
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if(in_array(optional(Auth::user()->userRole)->peran, ['admin', 'divisi_pelatihan']))
                                        <a href="{{ route('admin.penilaian.form', [$jadwal->id_jadwal, $t->id_trainee]) }}" 
                                           class="btn btn-sm {{ $t->nilai_akhir ? 'btn-info' : 'btn-primary' }} btn-block">
                                            <i class="fas fa-edit"></i> {{ $t->nilai_akhir ? 'Edit Nilai' : 'Mulai Penilaian' }}
                                        </a>
                                    @else
                                        <!-- MONITORING -->
                                        @if(!$t->nilai_akhir)
                                            <div class="text-center p-1 border rounded bg-light border-primary">
                                                <span class="text-primary font-weight-bold small">
                                                    <i class="fas fa-bullhorn mr-1"></i> SIAP DIPANGGIL
                                                </span>
                                            </div>
                                        @else
                                            <div class="text-center p-1 border rounded bg-light">
                                                <span class="text-muted small">
                                                    <i class="fas fa-door-closed mr-1"></i> SELESAI
                                                </span>
                                            </div>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada peserta yang mendaftar di jadwal ini.</td>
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