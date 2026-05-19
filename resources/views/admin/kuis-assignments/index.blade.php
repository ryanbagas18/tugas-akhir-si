@extends('layouts.app')

@section('title', 'Penugasan Kuis')
@section('page_title', 'Penugasan Kuis')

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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Monitoring Penugasan Kuis</h4>
                <div>
                    <a href="{{ route('admin.kuis-assignments.ranking') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-trophy mr-1"></i> Ranking
                    </a>
                    <a href="{{ route('admin.kuis.index') }}" class="btn btn-secondary btn-sm ml-2">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Kuis
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Informasi:</strong> Penugasan kuis dilakukan secara otomatis oleh sistem saat proses penilaian audisi (auto-assign). Setiap paket kuis dikelompokkan berdasarkan tingkat kesulitan.
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Assignment</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAssignments }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assignments->where('status', 'completed')->count() }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assignments->where('status', 'assigned')->count() }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Trainee</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTrainee }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 70px">#</th>
                                <th>Trainee</th>
                                <th>Paket Kuis</th>
                                <th>Jumlah Soal</th>
                                <th>Hasil</th>
                                <th>Status</th>
                                <th>Ditugaskan</th>
                                <th style="width: 200px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assignment)
                                <tr>
                                    <td>{{ ($assignments->currentPage() - 1) * $assignments->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $assignment->trainee->name }}</strong><br>
                                        <small class="text-muted">{{ $assignment->trainee->email_trainee }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-{{ $assignment->tingkat_kesulitan === 'mudah' ? 'info' : ($assignment->tingkat_kesulitan === 'sedang' ? 'warning' : 'danger') }} mr-2">
                                                {{ ucfirst($assignment->tingkat_kesulitan) }}
                                            </span>
                                            <small class="text-muted">{{ $assignment->hasilKuis->count() }} soal</small>
                                        </div>
                                        <div class="mt-1">
                                            @php
                                                $aspekList = $assignment->hasilKuis->groupBy(fn($hasil) => $hasil->kuis->aspek->nama_aspek);
                                            @endphp
                                            @foreach($aspekList as $aspek => $soalList)
                                                <span class="badge badge-secondary mr-1" style="font-size: 0.7em;">
                                                    {{ $aspek }} ({{ $soalList->count() }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $assignment->jumlah_soal }}</strong> soal<br>
                                        @if($assignment->is_completed)
                                            <small class="text-success">{{ $assignment->jumlah_benar }} benar</small>
                                        @else
                                            <small class="text-muted">Belum dikerjakan</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assignment->is_completed)
                                            <div>
                                                <strong>{{ $assignment->persentase_benar }}%</strong>
                                                <div class="progress" style="height: 8px; margin-top: 2px;">
                                                    <div class="progress-bar {{ $assignment->persentase_benar >= 80 ? 'bg-success' : ($assignment->persentase_benar >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                                                         style="width: {{ $assignment->persentase_benar }}%"></div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assignment->status === 'assigned')
                                            <span class="badge badge-warning">Belum Dikerjakan</span>
                                        @elseif($assignment->status === 'completed')
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $assignment->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $assignment->assigned_at->format('d M Y H:i') }}</small>
                                        @if($assignment->completed_at)
                                            <br><small class="text-success">Selesai: {{ $assignment->completed_at->format('d M H:i') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assignment->status === 'assigned')
                                            <form action="{{ route('admin.kuis-assignments.cancel', $assignment->id_assignment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button class="btn btn-warning btn-sm" onclick="return confirm('Batalkan penugasan kuis ini?')">
                                                    <i class="fas fa-times mr-1"></i> Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                        <h5>Belum ada penugasan kuis</h5>
                                        <p>Silakan lakukan auto-assign kuis terlebih dahulu.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Menampilkan {{ $assignments->firstItem() }} - {{ $assignments->lastItem() }} dari {{ $assignments->total() }} data
                    </div>
                    {{ $assignments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
