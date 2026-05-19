@extends('layouts.app')

@section('title', 'Detail Progres')
@section('page_title', 'Detail Progres')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detail Progres</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.target.index', $target->id_sesi) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <a href="{{ route('admin.progress.edit', [$target->id_target, $progress->id_progress]) }}" class="btn btn-warning" style="border-radius: 4px">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.progress.destroy', [$target->id_target, $progress->id_progress]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus progres ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="border-radius: 4px">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Target (Rencana)</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th width="40%">Sesi Latihan</th>
                                    <td>{{ $target->latihan->nama_sesi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Judul Lagu</th>
                                    <td>{{ $target->materi->judul_lagu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Aspek</th>
                                    <td>{{ ucfirst($target->kategori_target ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <th>Target Birama</th>
                                    <td>{{ $target->birama_start_target ?? '-' }} - {{ $target->birama_end_target ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Keterangan</th>
                                    <td>{{ $target->deskripsi_target ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Realisasi (Fakta Lapangan)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th width="40%">Aspek</th>
                                    <td>{{ ucfirst($target->kategori_target ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <th>Birama Realisasi</th>
                                    <td>{{ $progress->birama_start_realisasi }} - {{ $progress->birama_end_realisasi }}</td>
                                </tr>
                                <tr>
                                    <th>Presentase Tercapai</th>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $progress->progress_persentase }}%" aria-valuenow="{{ $progress->progress_persentase }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ $progress->progress_persentase }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Catatan Pelatih</th>
                                    <td>{{ $progress->catatan_pelatih ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori Target</th>
                                    <td>{{ ucfirst($target->kategori_target) }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat Oleh</th>
                                    <td>{{ $progress->user->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    if (confirm('Hapus progres ini?')) {
        document.querySelector('form[action*="destroy"]').submit();
    }
}
</script>
@endsection