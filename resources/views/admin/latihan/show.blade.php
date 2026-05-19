@extends('layouts.app')

@section('title', 'Detail Sesi Latihan')
@section('page_title', 'Detail Sesi Latihan')

@push('styles')
<style>
    .badge {
        font-size: 0.8rem;
        padding: 0.5em 0.8em;
    }
    .table-detail th {
        background-color: #f8f9fc;
        color: #4e73df;
        width: 35%;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            
            {{-- HEADER CARD --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold text-primary">Informasi Sesi</h4>
                
                <div>
                    <a href="{{ route('admin.latihan.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 0.25rem !important;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    {{-- KIRI: Info Utama --}}
                    <div class="col-md-6">
                        <table class="table table-bordered table-detail">
                            <tr>
                                <th>Nama Sesi</th>
                                <td class="font-weight-bold text-dark">{{ $latihan->nama_sesi }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $latihan->tanggal_sesi->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Waktu</th>
                                <td>
                                    <span class="badge badge-light border">
                                        {{ $latihan->waktu_mulai->format('H:i') }} - {{ $latihan->waktu_selesai->format('H:i') }} WIB
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td>{{ $latihan->lokasi }}</td>
                            </tr>
                        </table>
                    </div>

                    {{-- KANAN: Metadata--}}
                    <div class="col-md-6">
                        <table class="table table-bordered table-detail">
                            <tr>
                                <th>Jenis Sesi</th>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'reguler'  => 'badge-primary',
                                            'tambahan' => 'badge-info',
                                            'teori'    => 'badge-warning',
                                            'camp'     => 'badge-success'
                                        ][$latihan->jenis_sesi] ?? 'badge-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($latihan->jenis_sesi) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Pelatih</th>
                                <td>
                                    @if(($latihan->kehadiran_pelatih ?? true) == true)
                                        <span class="text-success">Hadir</span>
                                    @else
                                        <span class="text-danger">Tidak Hadir</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh</th>
                                <td>{{ $latihan->user->name ?? 'System' }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Update</th>
                                <td>{{ $latihan->updated_at ? $latihan->updated_at->diffForHumans() : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Klasifikasi</th>
                                <td>
                                    @foreach($latihan->klasifikasis as $klasifikasi)
                                        <span class="badge badge-primary mr-1">
                                            {{ $klasifikasi->nama_klasifikasi }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- TABEL TARGET LATIHAN --}}
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="font-weight-bold text-dark mb-0 pl-2" style="border-left: 4px solid #4e73df;">
                                &nbsp;Daftar Target Latihan
                            </h5>
                            <a href="{{ route('admin.target.index', $latihan->id_sesi) }}" class="btn btn-primary btn-sm">
                                Kelola Target
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Materi Lagu</th>
                                        <th>Kategori</th>
                                        <th>Rentang Birama</th>
                                        <th>Deskripsi Target</th>
                                        <th style="width: 80px;" class="text-center">Urutan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latihan->targets as $target)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold">{{ $target->materi->judul_lagu ?? '-' }}</td>
                                            <td>
                                                @php
                                                    $catBadge = [
                                                        'intonasi'    => 'badge-primary',
                                                        'diksi'   => 'badge-info',
                                                        'ritmik'    => 'badge-success',
                                                        'dinamika' => 'badge-warning',
                                                        'makna_lagu'  => 'badge-danger'
                                                    ][$target->kategori_target] ?? 'badge-secondary';
                                                @endphp
                                                <span class="badge {{ $catBadge }}">
                                                    {{ ucfirst($target->kategori_target) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border">
                                                    Bar {{ $target->birama_start_target }} - {{ $target->birama_end_target }}
                                                </span>
                                            </td>
                                            <td>{{ $target->deskripsi_target ?? '-' }}</td>
                                            <td class="text-center font-weight-bold">{{ $target->urutan }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3 text-muted font-italic">
                                                Tidak ada target latihan yang ditetapkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top-0 py-3 text-right">
                <a href="{{ route('admin.latihan.edit', $latihan->id_sesi) }}" class="btn btn-warning shadow-sm px-4" style="border-radius: 0.25rem !important;">
                    <i class="fas fa-edit mr-1"></i> Edit Sesi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection