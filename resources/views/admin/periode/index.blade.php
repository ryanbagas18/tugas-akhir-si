@extends('layouts.app')

@section('title', 'Manajemen Periode & Jadwal Audisi')
@section('page_title', 'Daftar Periode & Jadwal Audisi')

@push('styles')
<style>
    .collapsible-jadwal {
        background-color: #f8f9fc;
        border-top: 1px solid #e3e6f0;
        transition: all 0.3s ease;
    }

    .collapsible-header {
        cursor: pointer;
        padding: 16px 24px;
        background: #fff;
        border-bottom: 1px solid #e3e6f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .collapsible-body {
        display: none;
        padding: 20px 30px;
        background-color: #fcfcfd;
    }

    .collapsible-jadwal.show .collapsible-body {
        display: block;
    }

    .rotate {
        transition: transform 0.3s ease;
    }

    .rotate.up {
        transform: rotate(180deg);
    }

    /* GAP DINAMIS BERDASARKAN JUMLAH JADWAL */
    .gap-1 { margin-bottom: 1.5rem; }
    .gap-2 { margin-bottom: 3rem; }
    .gap-3 { margin-bottom: 4.5rem; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success shadow-sm mb-4">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger shadow-sm mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        {{-- BUTTON TAMBAH PERIODE --}}
        <div class="mb-4 text-right">
            <a href="{{ route('admin.periode.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus mr-1"></i> Buat Periode Baru
            </a>
        </div>

        {{-- TABLE PERIODE (PARENT) --}}
        <div class="card shadow border-0">
            <div class="card-body p-0">
                <table class="table table-striped table-bordered table-hover table-light mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th>Periode</th>
                            <th>Durasi</th>
                            <th width="15%" class="text-center">Status</th>
                            <th width="20%" class="text-center">Aksi Periode</th>
                        </tr>
                    </thead>
                    <tbody>

                    @forelse($periodes as $i => $p)
                        <tr>
                            <td class="text-center font-weight-bold">{{ $i + 1 }}</td>

                            <td>
                                <strong>{{ $p->nama_periode }}</strong><br>
                                <small class="text-muted">{{ $p->tahun_akademik }}</small>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d F Y') }}
                                –
                                {{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d F Y') }}
                            </td>

                            <td class="text-center">
                                @if($p->status === 'aktif')
                                    <span class="badge badge-success px-3 py-2">AKTIF</span>
                                @elseif($p->status === 'mendatang')
                                    <span class="badge badge-info px-3 py-2">MENDATANG</span>
                                @else
                                    <span class="badge badge-secondary px-3 py-2">SELESAI</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center">

                                    {{-- AKTIFKAN --}}
                                    @if($p->status !== 'aktif')
                                        <form action="{{ route('admin.periode.aktifkan', $p->id_periode) }}" method="POST" class="mr-2">
                                            @csrf @method('PUT')
                                            <button class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-power-off mr-1"></i> Aktifkan
                                            </button>
                                        </form>
                                    @endif

                                    {{-- DROPDOWN AKSI PERIODE --}}
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" data-toggle="dropdown">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @if(in_array($p->status, ['aktif','mendatang']))
                                                <a class="dropdown-item"
                                                   href="{{ route('admin.jadwal.create') }}?id_periode={{ $p->id_periode }}">
                                                     <i class="fas fa-calendar-plus mr-2 "></i> Tambah Jadwal
                                                </a>
                                            @endif

                                            <a class="dropdown-item" href="{{ route('admin.periode.edit', $p->id_periode) }}">
                                                <i class="fas fa-edit mr-2 "></i> Edit Periode
                                            </a>

                                            <div class="dropdown-divider"></div>

                                            <form action="{{ route('admin.periode.destroy', $p->id_periode) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="dropdown-item text-danger"
                                                        onclick="return confirm('Menghapus periode akan menghapus semua jadwal di dalamnya. Yakin?')">
                                                    <i class="fas fa-trash mr-2"></i> Hapus Periode
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        {{-- COLLAPSIBLE JADWAL (CHILD) --}}
                        @php
                            $count = $p->jadwalAudisis->count();
                            $gapClass = $count <= 1 ? 'gap-1' : ($count == 2 ? 'gap-2' : 'gap-3');
                        @endphp

                        <tr class="{{ $gapClass }}">
                            <td colspan="5" class="p-0">
                                <div class="collapsible-jadwal" id="jadwal-{{ $p->id_periode }}">
                                    <div class="collapsible-header" onclick="toggle({{ $p->id_periode }})">
                                        <strong>
                                            <i class="fas fa-clipboard-list mr-2 text-primary"></i>
                                           Jadwal Audisi Periode: {{ $p->nama_periode }} ({{ $count }})
                                        </strong>
                                        <i class="fas fa-chevron-down rotate" id="icon-{{ $p->id_periode }}"></i>
                                    </div>
                                    <br>
                                    <div class="collapsible-body">
                                        @if($count > 0)
                                            <table class="table table-sm table-bordered table-hover bg-white">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="text-center">Tanggal</th>
                                                        <th class="text-center">Jam</th>
                                                        <th>Lokasi</th>
                                                        <th class="text-center">Kuota (Terisi/Maks)</th>
                                                        <th class="text-center" width="15%">Aksi Jadwal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($p->jadwalAudisis as $j)
                                                        <tr>
                                                            <td class="text-center">{{ \Carbon\Carbon::parse($j->tanggal_audisi)->translatedFormat('d F Y') }}</td>
                                                            <td class="text-center">{{ substr($j->waktu_mulai,0,5) }} - {{ substr($j->waktu_selesai,0,5) }}</td>
                                                            <td>{{ $j->lokasi }}</td>
                                                            <td class="text-center">
                                                                <span class="badge badge-pill {{ $j->slot_terisi >= $j->slot_maksimal ? 'badge-danger' : 'badge-light border' }}">
                                                                    {{ $j->slot_terisi }} / {{ $j->slot_maksimal }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                                            type="button" id="dropdownMenuButton-{{ $j->id_jadwal }}" 
                                                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-v"></i>
                                                                    </button>
                                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton-{{ $j->id_jadwal }}">
                                                                        <a class="dropdown-item" href="{{ route('admin.jadwal.show', $j->id_jadwal) }}" title="Lihat Detail">
                                                                            <i class="fas fa-eye mr-2"></i> Lihat Detail
                                                                        </a>
                                                                        <a class="dropdown-item" href="{{ route('admin.jadwal.edit', $j->id_jadwal) }}" title="Edit Jadwal">
                                                                            <i class="fas fa-edit mr-2"></i> Edit Jadwal
                                                                        </a>
                                                                        <div class="dropdown-divider"></div>
                                                                        <form action="{{ route('admin.jadwal.destroy', $j->id_jadwal) }}" method="POST" class="d-inline">
                                                                            @csrf @method('DELETE')
                                                                            <button type="submit" class="dropdown-item text-danger" 
                                                                                    title="Hapus Jadwal"
                                                                                    onclick="return confirm('Hapus jadwal audisi ini?')">
                                                                                <i class="fas fa-trash mr-2"></i> Hapus Jadwal
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                                                Belum ada jadwal untuk periode ini.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                Belum ada data periode.
                            </td>
                        </tr>
                    @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function toggle(id) {
    const el = document.getElementById('jadwal-' + id);
    const icon = document.getElementById('icon-' + id);
    el.classList.toggle('show');
    icon.classList.toggle('up');
}
</script>
@endsection