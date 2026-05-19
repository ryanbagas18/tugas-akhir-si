@extends('layouts.app')

@section('title', 'Booking Jadwal Audisi')
@section('page_title', 'Booking Jadwal Audisi')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('error'))
            <div class="alert alert-danger shadow-sm border-0">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
        @endif

        {{-- TAMPILAN JIKA SUDAH BOOKING --}}
        @if($trainee->id_jadwal && $trainee->jadwalAudisi)
            @if($sudahDinilai)
                {{-- TAMPILAN UNTUK YANG SUDAH DINILAI --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-check-circle mr-2"></i>
                            Audisi Selesai
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Terima kasih telah mengikuti audisi. Berikut adalah jadwal audisi yang telah Anda ikuti:</p>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Registrasi</th>
                                        <th>Hari & Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge badge-primary">#{{ $trainee->id_trainee }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($trainee->jadwalAudisi->tanggal_audisi)->isoFormat('dddd, D MMMM Y') }}</td>
                                        <td>{{ substr($trainee->jadwalAudisi->waktu_mulai, 0, 5) }} - {{ substr($trainee->jadwalAudisi->waktu_selesai, 0, 5) }} WIB</td>
                                        <td><span class="font-weight-bold text-primary">{{ $trainee->jadwalAudisi->lokasi }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-check-circle mr-2"></i> 
                                <strong>Audisi Anda telah selesai dan telah dinilai.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- TAMPILAN UNTUK YANG BELUM DINILAI --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-check-circle mr-2"></i>
                            Konfirmasi Pendaftaran Jadwal
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Anda telah terdaftar untuk mengikuti audisi. Silakan simpan informasi jadwal di bawah ini:</p>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Registrasi</th>
                                        <th>Hari & Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge badge-primary">#{{ $trainee->id_trainee }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($trainee->jadwalAudisi->tanggal_audisi)->isoFormat('dddd, D MMMM Y') }}</td>
                                        <td>{{ substr($trainee->jadwalAudisi->waktu_mulai, 0, 5) }} - {{ substr($trainee->jadwalAudisi->waktu_selesai, 0, 5) }} WIB</td>
                                        <td><span class="font-weight-bold text-primary">{{ $trainee->jadwalAudisi->lokasi }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Opsi pembatalan --}}
                        <div class="mt-4 pt-3 border-top">
                            @if($bolehBatal)
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                                    <div>
                                        <h6 class="font-weight-bold text-danger mb-1">Ingin mengubah jadwal?</h6>
                                        <p class="small text-muted mb-md-0">Batalkan jadwal ini terlebih dahulu untuk memilih slot waktu lain.</p>
                                    </div>
                                    <form action="{{ route('trainee.booking.cancel') }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan jadwal ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-danger font-weight-bold px-4 shadow-sm">
                                            Batalkan Jadwal
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="alert alert-light border mb-0 small text-muted">
                                    <i class="fas fa-info-circle mr-1"></i> Perubahan jadwal sudah tidak dapat dilakukan (Maksimal H-1 sebelum pelaksanaan).
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        
        {{--Belum booking--}}
        @else
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Perhatian
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">Anda belum memilih jadwal audisi. Silakan pilih salah satu slot yang tersedia di bawah ini.</p>
                </div>
            </div>

            <div class="row">
                @forelse($jadwals as $j)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-primary">
                                <i class="fas fa-calendar mr-2"></i>
                                {{ \Carbon\Carbon::parse($j->tanggal_audisi)->isoFormat('dddd, D MMM Y') }}
                            </h6>
                        </div>
                        <div class="card-body text-center">
                            <h3 class="text-primary font-weight-bold mb-0">{{ substr($j->waktu_mulai, 0, 5) }}</h3>
                            <p class="text-muted">s/d {{ substr($j->waktu_selesai, 0, 5) }} WIB</p>
                            
                            <hr>

                            <p class="mb-1">Lokasi:</p>
                            <h5 class="font-weight-bold text-dark mb-3">{{ $j->lokasi }}</h5>
                            
                            <p class="mb-3">
                                Sisa Kuota: 
                                <strong class="text-danger">{{ $j->slot_maksimal - $j->slot_terisi }}</strong> / {{ $j->slot_maksimal }}
                            </p>
                            
                            <form action="{{ route('trainee.booking.book') }}" method="POST" onsubmit="return confirm('Yakin memilih slot jadwal ini?');">
                                @csrf
                                <input type="hidden" name="id_jadwal" value="{{ $j->id_jadwal }}">
                                <button type="submit" class="btn btn-primary btn-block shadow-sm" 
                                    {{ ($j->slot_maksimal - $j->slot_terisi) <= 0 ? 'disabled' : '' }}>
                                    {{ ($j->slot_maksimal - $j->slot_terisi) <= 0 ? 'Slot Habis' : 'Ambil Slot Ini' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-calendar-times fa-4x text-light mb-3"></i>
                            <h2 class="font-weight-bold text-dark">Jadwal Belum Tersedia</h2>
                            <p class="lead text-muted">Saat ini belum ada slot audisi yang dibuka. Silakan cek kembali secara berkala.</p>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        @endif

        {{-- Info --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Penting
                </h6>
                <ul class="mb-0">
                    <li>Pilih slot jadwal audisi yang sesuai dengan ketersediaan waktu Anda.</li>
                    <li>Pembatalan jadwal dapat dilakukan maksimal H-1 sebelum pelaksanaan.</li>
                    <li>Hadir tepat waktu pada jadwal yang telah dipilih.</li>
                    <li>Hubungi pengurus jika ada pertanyaan mengenai jadwal audisi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
