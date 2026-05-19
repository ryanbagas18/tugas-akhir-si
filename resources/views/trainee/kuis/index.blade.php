@extends('layouts.app')

@section('title', 'Kuis')
@section('page_title', 'Kuis')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Daftar Paket Kuis Anda</h4>
            </div>
            <div class="card-body">
                @forelse($assignments->groupBy('tingkat_kesulitan') as $difficulty => $assignmentGroup)
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <h5 class="mb-0 mr-3">
                                @switch($difficulty)
                                    @case('mudah')
                                        <span class="badge badge-info">Paket Mudah</span>
                                        @break
                                    @case('sedang')
                                        <span class="badge badge-warning">Paket Sedang</span>
                                        @break
                                    @case('sulit')
                                        <span class="badge badge-danger">Paket Sulit</span>
                                        @break
                                @endswitch
                            </h5>
                            <small class="text-muted">{{ $assignmentGroup->count() }} paket soal</small>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 70px">#</th>
                                        <th>Kategori</th>
                                        <th>Jumlah Soal</th>
                                        <th style="width: 140px">Status</th>
                                        <th style="width: 160px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignmentGroup as $index => $assignment)
                                        @php
                                            //Cek apakah bisa dibuka (simple unlock - hanya perlu kerjakan sebelumnya)
                                            $canOpen = true;
                                            
                                            if ($difficulty === 'sedang') {
                                                // Cek apakah ada assignment mudah yang sudah completed
                                                $mudahAssignment = $assignments->where('tingkat_kesulitan', 'mudah')->first();
                                                $canOpen = !$mudahAssignment || $mudahAssignment->is_completed;
                                            } elseif ($difficulty === 'sulit') {
                                                // Cek apakah ada assignment sedang yang sudah completed
                                                $sedangAssignment = $assignments->where('tingkat_kesulitan', 'sedang')->first();
                                                $canOpen = !$sedangAssignment || $sedangAssignment->is_completed;
                                            }
                                            
                                            // Group soal per aspek
                                            $soalPerAspek = $assignment->hasilKuis->groupBy(fn($hasil) => $hasil->kuis->aspek->nama_aspek);
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @foreach($soalPerAspek as $aspek => $soalList)
                                                    <span class="badge badge-secondary mr-1">{{ $aspek }} ({{ $soalList->count() }})</span>
                                                @endforeach
                                            </td>
                                            <td>
                                                <strong>{{ $assignment->jumlah_soal }}</strong> soal
                                                @if($assignment->is_completed)
                                                    <br><small class="text-success">{{ $assignment->jumlah_benar }} benar ({{ $assignment->persentase_benar }}%)</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($assignment->is_completed)
                                                    <span class="badge badge-success">Selesai</span>
                                                @elseif(!$canOpen)
                                                    <span class="badge badge-secondary">Terkunci</span>
                                                @else
                                                    <span class="badge badge-warning">Belum Dikerjakan</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($assignment->is_completed)
                                                    <a href="{{ route('trainee.kuis.show', $assignment->id_assignment) }}" class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye mr-1"></i> Lihat Hasil
                                                    </a>
                                                @elseif($canOpen)
                                                    <a href="{{ route('trainee.kuis.show', $assignment->id_assignment) }}" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-play mr-1"></i> Kerjakan
                                                    </a>
                                                @else
                                                    <button class="btn btn-secondary btn-sm" disabled>
                                                        <i class="fas fa-lock mr-1"></i> Terkunci
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if(!$canOpen && $difficulty !== 'mudah')
                            <div class="alert alert-warning mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                @switch($difficulty)
                                    @case('sedang')
                                        Selesaikan Paket Mudah terlebih dahulu untuk membuka paket ini.
                                        @break
                                    @case('sulit')
                                        Selesaikan Paket Sedang terlebih dahulu untuk membuka paket ini.
                                        @break
                                @endswitch
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                        <h5>Belum ada kuis yang di-assign</h5>
                        <p>Silakan tunggu penugasan kuis dari admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
