@extends('layouts.app')

@section('title', 'Periode Latihan')
@section('page_title', 'Kelola Periode Latihan')

@push('styles')
<style>
    .vertical-middle { vertical-align: middle !important; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        @if(session('success'))
            <div class="alert alert-success rounded-0 shadow-sm mb-4 border-0">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-0 shadow-sm mb-4 border-0">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="mb-3 text-right">
            <a href="{{ route('admin.periode_latihan.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus mr-2"></i> Buat Periode Latihan
            </a>
        </div>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body p-0">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th class="text-center py-3" style="width: 5%">#</th>
                            <th class="py-3" style="width: 30%">Periode & Tahun</th>
                            <th class="py-3" style="width: 25%">Durasi Pelaksanaan</th>
                            <th class="text-center py-3" style="width: 15%">Status</th>
                            <th class="text-center py-3" style="width: 25%">Aksi Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodes as $index => $p)
                        <tr>
                            <td class="text-center vertical-middle font-weight-bold text-secondary">{{ $index + 1 }}</td>
                            
                            {{-- PERIODE & TAHUN --}}
                            <td class="vertical-middle">
                                <div class="font-weight-bold">{{ $p->nama_periode }}</div>  
                                <small class="text-muted font-italic">
                                    Tahun Akademik: {{ $p->tahun_akademik ?? '-' }}
                                </small>
                            </td>

                            <td class="vertical-middle">
                                <div class="text-dark" style="white-space: nowrap;">
                                    <i class="far fa-calendar-alt mr-1 text-muted"></i> 
                                    {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }} 
                                    <span class="mx-2 text-muted">-</span> 
                                    {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
                                </div>
                            </td>

                            {{-- STATUS BADGE --}}
                            <td class="text-center vertical-middle">
                                @if($p->status == 'aktif')
                                    <span class="badge badge-success px-3 py-2 shadow-sm">Aktif</span>
                                @elseif($p->status == 'mendatang')
                                    <span class="badge badge-info px-3 py-2 shadow-sm">Mendatang</span>
                                @else
                                    <span class="badge badge-secondary px-3 py-2" style="opacity: 0.8;"> Selesai</span>                   
                                @endif
                            </td>

                            <td class="text-center vertical-middle">
                                <div class="d-flex justify-content-center align-items-center">
                                    {{-- Tombol Aktifkan --}}
                                    @if($p->status != 'aktif')
                                        <form action="{{ route('admin.periode_latihan.aktifkan', $p->id_periode) }}" method="POST" onsubmit="return confirm('Aktifkan periode latihan ini?')" class="mr-1">
                                            @csrf @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Set Aktif">
                                                <i class="fas fa-power-off"></i> Aktifkan
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.periode_latihan.show', $p->id_periode) }}" class="btn btn-sm btn-outline-primary mr-1" title="Detail">
                                        <i class="fas fa-info-eye"></i> Detail
                                    </a>


                                    {{-- Dropdown untuk Edit dan Hapus --}}
                                    <div class="dropdown ml-2">
                                        <button class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('admin.periode_latihan.edit', $p->id_periode) }}">
                                                <i class="fas fa-edit mr-2"></i> Edit
                                            </a>

                                            <form action="{{ route('admin.periode_latihan.destroy', $p->id_periode) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="fas fa-trash mr-2"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted italic">
                                Belum ada data periode latihan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection