@extends('layouts.app')

@section('title', 'Manajemen Aspek Penilaian')
@section('page_title', 'Manajemen Aspek & Bobot Penilaian')

@push('styles')
<style>
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong>Perhatian!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @php
            $total = isset($totalBobot) ? $totalBobot : 0;
            $persen = round($total * 100, 2); 
            
            // Tentukan status
            if (abs($persen - 100) < 0.01) {
                $status = 'pas';
                $alertClass = 'alert-success';
                $pesan = "SEMPURNA! Total bobot pas 100%. Sistem siap digunakan.";
            } elseif ($persen < 100) {
                $status = 'kurang';
                $alertClass = 'alert-warning';
                $kurang = 100 - $persen;
                $pesan = "PERHATIAN: Total bobot masih " . $persen . "%. Masih kurang " . $kurang . "%. Harap tambahkan bobot.";
            } else {
                $status = 'lebih';
                $alertClass = 'alert-danger';
                $lebih = $persen - 100;
                $pesan = "PERINGATAN: Total bobot " . $persen . "%. Kelebihan " . $lebih . "%. Ini dapat mempengaruhi perhitungan penilaian. Wajib untuk menyesuaikan bobot agar total 100%.";
            }
        @endphp

        <div class="alert {{ $alertClass }} shadow-sm mb-4 border-left-{{ $status == 'pas' ? 'success' : ($status == 'kurang' ? 'warning' : 'danger') }}">
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    @if($status == 'pas')
                        <i class="fas fa-check-circle fa-2x"></i>
                    @elseif($status == 'kurang')
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                    @else
                        <i class="fas fa-times-circle fa-2x"></i>
                    @endif
                </div>
                <div>
                    <h5 class="font-weight-bold mb-0">Total Bobot: {{ $persen }}%</h5>
                    <small>{{ $pesan }}</small>
                </div>
            </div>
        </div>

        <div class="mb-3 text-right">
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-info shadow mr-2">
                <i class="fas fa-folder-plus mr-2"></i> Tambah Kategori
            </a>
            
            <a href="{{ route('admin.aspek.create') }}" class="btn btn-primary shadow">
                <i class="fas fa-plus mr-2"></i> Tambah Aspek
            </a>
        </div>

        {{-- FORM INDUK UNTUK BOBOT MASSAL --}}
        {{-- Input di dalam tabel terhubung ke sini via atribut form="formUpdateBobot" --}}
        <form id="formUpdateBobot" action="{{ route('admin.aspek.update_massal') }}" method="POST">
            @csrf
        </form>

        {{-- LOOPING KATEGORI --}}
        @foreach($kategoris as $kategori)
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary text-uppercase mr-3">
                     {{ $kategori->nama_kategori }}
                    </h6>
                    
                    {{--TOMBOL HAPUS KATEGORI --}}
                    <form action="{{ route('admin.kategori.destroy', $kategori->id_kategori_penilaian) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Kategori {{ $kategori->nama_kategori }}? \n\nPERINGATAN: Penghapusan akan ditolak jika ada aspek di dalamnya.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm badge-pill px-3" title="Hapus Kategori">
                            <i class="fas fa-trash"></i> Hapus Kategori
                        </button>
                    </form>
                </div>
                
                @if($kategori->butuh_judul_lagu)
                    <span class="badge badge-warning text-dark">
                        <i class="fas fa-music"></i> Memerlukan Judul Lagu
                    </span>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 30%">Nama Aspek</th>
                                <th>Deskripsi/Keterangan</th>
                                <th style="width: 20%" class="text-center">Bobot (%)</th>
                                <th style="width: 10%" class="text-center">Max Skor</th>
                                <th style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategori->aspeks as $index => $a)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-weight-bold">{{ $a->nama_aspek }}</td>
                                <td>{{ $a->deskripsi ?? '-' }}</td>
                                
                                {{-- KOLOM BOBOT DENGAN BUTTON SIMPAN (MASSAL) --}}
                                <td class="text-center">
                                    @if($a->nilai_maksimal > 0)
                                        <div class="d-flex align-items-center justify-content-center">
                                            {{-- INPUT: Terhubung ke formUpdateBobot --}}
                                            <input type="number" 
                                                   form="formUpdateBobot" 
                                                   name="bobot[{{ $a->id_aspek }}]" 
                                                   value="{{ number_format($a->bobot * 100, 0) }}" 
                                                   class="form-control form-control-sm text-center mr-2 font-weight-bold" 
                                                   style="width: 70px;" min="0" max="100">
                                            
                                            {{-- Klik tombol ini manapun akan menyimpan SEMUA data --}}
                                            <button type="submit" form="formUpdateBobot" class="btn btn-outline-success btn-sm badge-pill px-3" style="border-radius: 4px;" title="Simpan Semua Perubahan">
                                                 Simpan
                                            </button>
                                        </div>
                                    @else
                                        <span class="badge badge-secondary">Deskriptif</span>
                                    @endif
                                </td>
                                
                                <td class="text-center">{{ $a->nilai_maksimal > 0 ? $a->nilai_maksimal : '-' }}</td>
                                
                                <td>
                                    <div class="dropdown d-flex justify-content-center">
                                        <button class="btn btn-light btn-sm border rounded-pill px-3 dropdown-toggle" 
                                                style="border-radius: 0.25rem !important;"
                                                type="button" data-toggle="dropdown">
                                                Aksi
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('admin.aspek.edit', $a->id_aspek) }}">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.aspek.destroy', $a->id_aspek) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin hapus aspek {{ $a->nama_aspek }}?')">
                                                    <i class="fas fa-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada aspek di kategori ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>

@endsection