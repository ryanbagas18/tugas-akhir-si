@extends('layouts.app')

@section('title', 'Progres Materi')
@section('page_title', 'Progres Materi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Progres Lagu: {{ $materi->judul_lagu }}</h4>
                <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th width="40%">Judul Lagu</th>
                                    <td>{{ $materi->judul_lagu }}</td>
                                </tr>
                                <tr>
                                    <th>Total Bar (Birama)</th>
                                    <td>{{ $totalBars }}</td>
                                </tr>
                                <tr>
                                    <th>Total Halaman</th>
                                    <td>{{ $materi->total_halaman ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Partitur</th>
                                    <td>
                                        @if($materi->file_notasi)
                                            <a href="{{ $materi->file_notasi }}" target="_blank">Lihat</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            Progres dihitung dari total cakupan birama realisasi pada semua target di lagu ini, dikelompokkan per kategori target.
                        </div>
                    </div>
                </div>

                @if($totalBars <= 0)
                    <div class="alert alert-warning">Total bar pada materi ini belum diisi, sehingga progress tidak bisa dihitung.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 60px">#</th>
                                    <th>Kategori Target</th>
                                    <th style="width: 220px">Cakupan</th>
                                    <th style="width: 260px">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($progressKategori as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ ucfirst($row['kategori']) }}</td>
                                        <td>{{ $row['covered'] }} / {{ $row['total'] }} bar</td>
                                        <td>
                                            <div class="progress" style="height: 18px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $row['percent'] }}%" aria-valuenow="{{ $row['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ $row['percent'] }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data progres untuk materi ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
