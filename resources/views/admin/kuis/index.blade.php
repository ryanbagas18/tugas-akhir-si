@extends('layouts.app')

@section('title', 'Bank Kuis')
@section('page_title', 'Bank Kuis')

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
                <h4 class="mb-0">Daftar Kuis</h4>
                <div>
                    <a href="{{ route('admin.kuis.create') }}" class="btn btn-primary rounded-0">
                        <i class="fas fa-plus rounded-0mr-1"></i> Tambah Kuis
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 70px">#</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th style="width: 120px">Kesulitan</th>
                                <th style="width: 170px">Jenis</th>
                                <th style="width: 200px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kuis as $k)
                                <tr>
                                    <td>{{ ($kuis->currentPage() - 1) * $kuis->perPage() + $loop->iteration }}</td>
                                    <td>{{ $k->judul_kuis }}</td>
                                    <td>{{ $k->aspek->kategori->nama_kategori ?? '-' }}</td>
                                    <td>{{ ucfirst($k->tingkat_kesulitan) }}</td>
                                    <td>{{ $k->jenis_kuis }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown">
                                                Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('admin.kuis.edit', $k->id_kuis) }}">
                                                    <i class="fas fa-edit mr-2"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.kuis.destroy', $k->id_kuis) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item text-danger" onclick="return confirm('Hapus kuis ini?')">
                                                        <i class="fas fa-trash mr-2"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada kuis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $kuis->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
