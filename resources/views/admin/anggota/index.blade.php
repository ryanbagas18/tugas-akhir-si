@extends('layouts.app')

@section('title', 'Data Anggota & Trainee')
@section('page_title', 'Data Anggota & Trainee')

@push('styles')
<style>
    .custom-tabs {
        border-bottom: 2px solid #e3e6f0;
    }

    .custom-tabs .nav-link {
        color: #858796; 
        border: none;
        border-bottom: 3px solid transparent;
        padding: 0.75rem 1.25rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .custom-tabs .nav-link:hover {
        border: none;
        color: #4e73df;
        background-color: #f8f9fc;
    }

    .custom-tabs .nav-link.active {
        color: #4e73df !important; 
        background-color: transparent;
        border: none;
        border-bottom: 3px solid #4e73df; 
    }

    .badge-tab {
        background-color: #eaecf4; 
        color: #858796;
        font-weight: 700;
    }

    .nav-link.active .badge-tab {
        background-color: #4e73df;
        color: #fff;
    }
    .nav-tabs .nav-link { font-weight: 600; color: #6c757d; }
    .nav-tabs .nav-link.active { color: #6777ef; border-bottom: 2px solid #6777ef; }
    
    .badge-trainee { background-color: #20c997; color: white; }
    .badge-anggota { background-color: #6c757d; color: white; }
    
    .btn-group-action .btn { margin-left: 5px; margin-bottom: 5px; }
    
    .card-klasifikasi { border: 1px solid #e3e6f0; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .card-klasifikasi .card-header { background-color: #f8f9fc; border-bottom: 1px solid #e3e6f0; }

    .btn-group-action .btn { margin-left: 5px; margin-bottom: 5px; }
    .progress { background-color: #eaecf4; border-radius: 10px; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade shadow-sm">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Daftar Anggota & Trainee</h4>
                <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary btn-sm rounded-0 shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Pengurus
                </a>
            </div>

            <div class="card-body">
                {{-- TAB HEADERS --}}
                <ul class="nav nav-tabs custom-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="trainee-tab" data-toggle="tab" href="#trainee" role="tab">
                            Trainee Aktif
                            <span class="badge badge-tab ml-1">{{ $traineesByKlasifikasi->flatten()->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="mengulang-tab" data-toggle="tab" href="#mengulang" role="tab">
                            Trainee Mengulang
                            <span class="badge badge-tab ml-1">{{ $traineesMengulang->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="anggota-tab" data-toggle="tab" href="#anggota" role="tab">
                            Anggota
                            <span class="badge badge-tab ml-1">{{ $anggotaAktif->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="pengurus-tab" data-toggle="tab" href="#pengurus" role="tab">
                            Pengurus
                            <span class="badge badge-tab ml-1">{{ $pengurus->count() }}</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content mt-4" id="myTabContent">
                    {{-- TAB TRAINEE AKTIF  --}}
                    <div class="tab-pane fade show active" id="trainee" role="tabpanel">
                        @forelse($traineesByKlasifikasi as $suara => $groupedTrainees)
                            <div class="card card-klasifikasi border-left-primary mb-4">
                                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold text-dark">
                                        <i class="fas fa-microphone-alt mr-2 text-primary"></i> 
                                        Kelompok Suara: {{ $suara ? strtoupper($suara) : 'BELUM TERKLASIFIKASI' }}
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th width="5%">#</th>
                                                    <th>Nama</th>
                                                    <th class="text-center">Kehadiran</th>
                                                    <th class="text-center">Camp</th>
                                                    <th class="text-center">Konser</th>
                                                    <th class="text-center">Nilai Akhir (%)</th>
                                                    <th class="text-center" width="15%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($groupedTrainees as $trainee)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <b>{{ $trainee->user->name }}</b>
                                                        <br><small class="text-muted">{{ $trainee->klasifikasi->nama_klasifikasi ?? 'Umum' }}</small>
                                                    </td>
                                                    
                                                    <td class="text-center text-primary">
                                                        <span class="font-weight-bold">
                                                            {{ $trainee->persentase_kehadiran }}%
                                                        </span>
                                                    </td>

                                                    <td class="text-center">
                                                        @if($trainee->ikut_camp)
                                                            <span class="badge badge-success px-2" title="Trainee sudah mengikuti sesi Camp">Ikut</span>
                                                        @else
                                                            <span class="badge badge-light border text-muted px-2" title="Trainee belum mengikuti sesi Camp">Belum</span>
                                                        @endif
                                                    </td>

                                                    <td class="text-center">
                                                        @if($trainee->ikut_konser)
                                                            <span class="badge badge-success px-2" title="Trainee sudah hadir di Konser Akhir">Ikut</span>
                                                        @else
                                                            <span class="badge badge-light border text-muted px-2" title="Trainee belum hadir di Konser Akhir">Belum</span>
                                                        @endif
                                                    </td>

                                                
                                                    <td class="text-center">
                                                        <span class="font-weight-bold text-primary">{{ $trainee->nilai_akhir ?? 0 }}%</span>
                                                    </td>

                                                    <td class="text-right">
                                                    
                                                        @if($trainee->lulus_otomatis)
                                                            <span class="badge badge-success mb-1" title="Memenuhi syarat kelulusan otomatis">
                                                                <i class="fas fa-check-circle"></i> Lulus Otomatis
                                                            </span>
                                                            <br>
                                                        @endif
                                                        <div class="d-flex justify-content-center">
                                                            <a href="{{ route('admin.anggota.show_trainee', $trainee->id_trainee) }}" class="btn btn-info btn-sm mr-1">
                                                                <i class="fas fa-eye"></i> Detail
                                                            </a>
                                                            <a href="{{ route('rapor.show', $trainee->id_trainee) }}" class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-file-alt"></i> Rapor
                                                            </a>
                                                        </div>                                                                        
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info text-center py-4">Belum ada data Trainee aktif.</div>
                        @endforelse
                    </div>

                    {{-- TAB TRAINEE MENGULANG --}}
                    <div class="tab-pane fade" id="mengulang" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nama Trainee</th>
                                        <th>Periode Terakhir</th>
                                        <th class="text-center">Status Akhir</th>
                                        <th class="text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($traineesMengulang as $tm)
                                        <tr>
                                            <td>
                                                <b>{{ $tm->name }}</b>
                                                <br><small class="text-muted">{{ $tm->klasifikasi->nama_klasifikasi ?? '-' }}</small>
                                            </td>
                                            <td>{{ $tm->periode->nama_periode ?? '-' }}</td>
                                            <td class="text-center"><span class="badge badge-warning">WAJIB MENGULANG</span></td>
                                            <td class="text-right">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ route('admin.anggota.edit_trainee', $tm->id_trainee) }}" class="btn btn-primary btn-sm mr-1">
                                                        <i class="fas fa-redo"></i> Atur Ulang
                                                    </a>
                                                    <a href="{{ route('rapor.show', $tm->id_trainee) }}" class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-file-alt"></i> Lihat Rapor
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada data trainee yang mengulang.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB ANGGOTA BARU --}}
                    <div class="tab-pane fade" id="anggota" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Nama Lengkap</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($anggotaAktif as $anggota)
                                    <tr>
                                        <td>{{ ($loop->iteration) }}</td>
                                        <td><b>{{ $anggota->nama_lengkap }}</b></td>
                                        <td>{{ $anggota->email }}</td>
                                        <td><span class="badge badge-success">Anggota Aktif</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('admin.anggota.show_anggota', $anggota->id_anggota) }}" class="btn btn-sm btn-info mr-1">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            

                                                @if(auth()->user()->userRole->peran == 'admin')
                                                <form action="{{ route('admin.anggota.destroy', $anggota->id_anggota) }}" method="POST" onsubmit="return confirm('Hapus data anggota ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data anggota aktif.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB PENGURUS --}}
                    <div class="tab-pane fade" id="pengurus" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Nama Lengkap</th>
                                        <th>Email</th>
                                        <th>Tanggal Bergabung</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengurus as $pengurus)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $pengurus->nama_lengkap }}</b></td>
                                        <td>{{ $pengurus->email }}</td>
                                        <td>{{ $pengurus->tanggal_bergabung ? \Carbon\Carbon::parse($pengurus->tanggal_bergabung)->format('d M Y') : '-' }}</td>
                                        <td><span class="badge badge-primary">Pengurus</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('admin.anggota.show_anggota', $pengurus->id_anggota) }}" class="btn btn-sm btn-info mr-1">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                @if(auth()->user()->userRole->peran == 'admin')
                                                <form action="{{ route('admin.anggota.destroy', $pengurus->id_anggota) }}" method="POST" onsubmit="return confirm('Hapus data anggota ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengurus.</td></tr>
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


@if(session('akun_info'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <h5 class="alert-heading">
        <i class="fas fa-user-plus mr-2"></i>Akun Baru Berhasil Dibuat!
    </h5>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <strong>NRP (Username):</strong>
            <div class="font-monospace bg-light p-2 rounded">{{ session('akun_info.nrp') }}</div>
        </div>
        <div class="col-md-6">
            <strong>Password:</strong>
            <div class="font-monospace bg-light p-2 rounded">{{ session('akun_info.password') }}</div>
        </div>
    </div>
    <small class="text-muted">Simpan informasi ini dengan aman. User dapat mengubah password melalui halaman profil.</small>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@endsection