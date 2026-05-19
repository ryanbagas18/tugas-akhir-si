@extends('layouts.app')
@section('title', 'Bank Materi')
@section('page_title', 'Bank Materi Lagu')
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
            <div class="card-header d-flex justify-content-between">
                <h4>Daftar Lagu</h4>
                <a href="{{ route('admin.materi.create') }}" class="btn btn-primary shadow-sm" style="border-radius: 0.25rem !important;">
                    <i class="fas fa-plus fa-sm text-white-50 mr-2"></i> Tambah Lagu
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>Judul Lagu</th>
                                <th>Total Bar</th>
                                <th>Halaman</th>
                                <th>Partitur</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($materis as $m)
                            <tr>
                                <td>{{ $m->judul_lagu }}</td>
                                <td>{{ $m->total_bars }}</td>
                                <td>{{ $m->total_halaman ?? '-' }}</td>
                                <td>
                                    @if($m->file_notasi)
                                        <a href="{{ $m->file_notasi }}" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fas fa-file-pdf"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('admin.materi.show', $m->id_materi) }}">
                                                <i class="fas fa-chart-line mr-2"></i> Progress
                                            </a>
                                            <a class="dropdown-item" href="{{ route('admin.materi.edit', $m->id_materi) }}">
                                                <i class="fas fa-edit mr-2"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.materi.destroy', $m->id_materi) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="dropdown-item text-danger" onclick="return confirm('Hapus?')">
                                                    <i class="fas fa-trash mr-2"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $materis->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection