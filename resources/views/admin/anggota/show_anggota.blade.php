@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('page_title', 'Detail Anggota')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detail Anggota</h4>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="mb-3">Informasi</h6>
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="35%">Nama</th>
                                <td>{{ $anggota->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $anggota->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No. HP</th>
                                <td>{{ $anggota->nomor_telepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>{{ ucfirst($anggota->status_keanggotaan) }}</td>
                            </tr>
                        </table>

                        <form action="{{ route('admin.anggota.destroy', $anggota->id_anggota) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus data anggota ini?')">Hapus Anggota</button>
                        </form>
                    </div>

                    <div class="col-md-8">
                        <h6 class="mb-3">Riwayat Perubahan Status</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="20%">Tanggal</th>
                                        <th width="20%">Status Sebelumnya</th>
                                        <th width="20%">Status Baru</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($anggota->riwayats as $r)
                                        <tr>
                                            <td>{{ optional($r->created_at)->format('d/m/Y H:i') }}</td>
                                            <td>{{ $r->status_sebelumnya ?? '-' }}</td>
                                            <td>{{ $r->status_baru ?? '-' }}</td>
                                            <td>{{ $r->keterangan ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Belum ada riwayat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
