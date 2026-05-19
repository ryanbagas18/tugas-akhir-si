@extends('layouts.app')

@section('title', 'Daftar Target Latihan')
@section('page_title', 'Daftar Target Latihan')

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
                <div>
                    <h4 class="mb-0">Target - {{ $latihan->nama_sesi }}</h4>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d/m/Y') }}</small>
                </div>
                <div>
                    <a href="{{ route('admin.latihan.index', $latihan->id_sesi) }}" class="btn btn-secondary btn-sm" style="border-radius: 0.25rem !important;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <a href="{{ route('admin.target.create', $latihan->id_sesi) }}" class="btn btn-primary btn-sm" style="border-radius: 0.25rem !important;">
                        <i class="fas fa-plus mr-1"></i> Tambah Target
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Materi</th>
                                <th>Kategori</th>
                                <th>Birama</th>
                                <th>Deskripsi</th>
                                <th>Urutan</th>
                                <th class="text-center">Progres</th>
                                <th style="min-width: 160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($targets as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $t->materi->judul_lagu ?? '-' }}</td>
                                    <td>{{ ucfirst($t->kategori_target) }}</td>
                                    <td>{{ $t->birama_start_target }} - {{ $t->birama_end_target }}</td>
                                    <td>{{ $t->deskripsi_target ?? '-' }}</td>
                                    <td>{{ $t->urutan ?? '-' }}</td>
                                    <td class="text-center">
                                        @if($t->latestProgress)
                                            <a href="{{ route('admin.progress.show', [$t->id_target, $t->latestProgress->id_progress]) }}" 
                                               class="btn btn-sm btn-info" title="Lihat Progres">
                                                <i class="fas fa-tasks"></i> Progres
                                            </a>
                                        @else
                                            <a href="{{ route('admin.progress.create', $t->id_target) }}" 
                                               class="btn btn-sm btn-success" title="Tambah Progres">
                                                <i class="fas fa-plus"></i> Tambah Progres
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown">
                                                Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{ route('admin.target.edit', $t->id_target) }}" class="dropdown-item"><i class="fas fa-edit mr-2"></i> Edit</a>
                                                <form action="{{ route('admin.target.destroy', $t->id_target) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Hapus target ini?')"><i class="fas fa-trash mr-2"></i> Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada target.</td>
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
