@extends('layouts.app')

@section('title', 'Daftar Rapor Trainee')
@section('page_title', 'Daftar Rapor Trainee')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>NRP</th>
                                <th>Nama</th>
                                <th>Kelompok Penilaian</th>
                                <th>Periode</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trainees as $t)
                                <tr>
                                    <td>{{ $t->user->pendaftaran->nrp ?? '-' }}</td>
                                    <td class="font-weight-bold">{{ $t->user->name }}</td>
                                    <td>{{ $t->klasifikasi->nama_klasifikasi ?? '-' }}</td>
                                    <td>{{ $t->periode->nama_periode ?? '-' }}</td>
                                    <td class="text-center">
                                        @php
                                            $status = $t->status ?? 'aktif';
                                            $badge = [
                                                'aktif' => 'badge-info',
                                                'lulus' => 'badge-success',
                                                'mengulang' => 'badge-warning'
                                            ][$status];
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ strtoupper($status) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('rapor.show', $t->id_trainee) }}" class="btn btn-primary btn-sm shadow-sm">
                                             Lihat Rapor
                                        </a>
                                        <!-- @if(!$t->rapor_diterbitkan)
                                            <span class="badge badge-secondary ml-1">Belum Terbit</span>
                                        @endif -->
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-4">Tidak ada data trainee.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $trainees->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection