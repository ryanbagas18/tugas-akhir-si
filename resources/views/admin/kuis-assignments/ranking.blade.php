@extends('layouts.app')

@section('title', 'Ranking Kuis')
@section('page_title', 'Ranking Kuis')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-trophy mr-2"></i>
                    Ranking Kuis
                </h4>
                <div>
                    <a href="{{ route('admin.kuis-assignments.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(empty($rankings))
                    <div class="text-center py-5">
                        <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data ranking</h5>
                        <p class="text-muted">Trainee yang sudah mengerjakan kuis akan muncul di sini.</p>
                        <a href="{{ route('admin.kuis-assignments.index') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i> Assign Kuis
                        </a>
                    </div>
                @else
                    @foreach($rankings as $voiceType => $traineeRankings)
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <span class="badge badge-primary">{{ ucfirst($voiceType) }}</span>
                                <small class="text-muted ml-2">({{ count($traineeRankings) }} peserta)</small>
                            </h5>
                            
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Nilai</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($traineeRankings as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $item['trainee']->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item['trainee']->user->email }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $item['nilai_kuis'] >= 80 ? 'success' : ($item['nilai_kuis'] >= 60 ? 'warning' : 'danger') }}">
                                                    {{ number_format($item['nilai_kuis'], 1) }}%
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $item['quiz_progress'] }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if(!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
