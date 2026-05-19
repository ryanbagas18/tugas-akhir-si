@extends('layouts.app')

@section('title', 'Detail Data Trainee')
@section('page_title', 'Data Lengkap Trainee')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="font-weight-bold text-dark border-bottom pb-2">Status Kepesertaan</h5>
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th class="bg-light" width="40%">Status Saat Ini</th>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'aktif' => 'badge-primary',
                                            'lulus' => 'badge-success',
                                            'mengulang' => 'badge-warning'
                                        ][$trainee->status] ?? 'badge-secondary';
                                    @endphp
                                    <span class="badge {{ $statusBadge }} px-3 py-1">
                                        {{ strtoupper($trainee->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kelompok Suara</th>
                                <td><span class="badge badge-info px-3 py-1">{{ $trainee->klasifikasi->nama_klasifikasi ?? 'Umum' }}</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nilai Akhir Audisi</th>
                                <td class="font-weight-bold text-primary">{{ $trainee->nilai_akhir ?? '0' }} %</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="font-weight-bold text-dark border-bottom pb-2">Informasi Jadwal</h5>
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th class="bg-light" width="40%">Periode</th>
                                <td>{{ $trainee->jadwalAudisi->periode->nama_periode ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Waktu Audisi</th>
                                <td>
                                    @if($trainee->jadwalAudisi && $trainee->jadwalAudisi->tanggal_audisi)
                                        {{ \Carbon\Carbon::parse($trainee->jadwalAudisi->tanggal_audisi)->translatedFormat('d F Y') }}
                                        ({{ substr($trainee->jadwalAudisi->waktu_mulai, 0, 5) }} WIB)
                                    @else
                                        <span class="text-danger italic">Belum memilih jadwal</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Lokasi</th>
                                <td>{{ $trainee->jadwalAudisi->lokasi ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h5 class="font-weight-bold text-dark border-bottom pb-2 mb-3">Biodata Form Pendaftaran</h5>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th class="bg-light" width="40%">NRP</th>
                                <td class="font-weight-bold text-dark">{{ $trainee->nrp }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Lengkap</th>
                                <td class="text-dark">{{ $trainee->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Email</th>
                                <td>{{ $trainee->email_trainee }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nomor Telepon</th>
                                <td>{{ $trainee->nomor_telepon }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered table-sm">
                            <tr>
                                <th class="bg-light" width="40%">Fakultas</th>
                                <td>{{ $trainee->fakultas }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Pengalaman Musik</th>
                                <td>{{ $trainee->pengalaman_musik }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Terdaftar Pada</th>
                                <td>
                                    @if($trainee->tanggal_daftar)
                                        {{ $trainee->tanggal_daftar->translatedFormat('d F Y, H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    @if($trainee->nilai_akhir)
                        <a href="{{ route('rapor.show', $trainee->id_trainee) }}" class="btn btn-info px-4 mr-2">
                            Lihat Rapor Detail
                        </a>
                    @endif
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .bg-light { background-color: #f8f9fc !important; }
    .italic { font-style: italic; }
    .badge { font-weight: 600; border-radius: 4px; }
    .table-sm th, .table-sm td { padding: 0.5rem; }
</style>
@endsection