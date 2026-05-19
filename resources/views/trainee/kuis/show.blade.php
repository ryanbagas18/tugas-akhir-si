@extends('layouts.app')

@section('title', 'Kerjakan Kuis')
@section('page_title', 'Kerjakan Kuis')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Paket Kuis - {{ ucfirst($assignment->tingkat_kesulitan) }}</h4>
                    <small class="text-muted">{{ $assignment->hasilKuis->count() }} soal</small>
                </div>
                <a href="{{ route('trainee.kuis.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">

                @if($assignment->is_completed)
                    <!-- HASIL COMPLETED -->
                    <div class="alert alert-success">
                        <h5><i class="fas fa-check-circle mr-2"></i>Kuis Selesai!</h5>
                        <p class="mb-0">
                            <strong>Hasil:</strong> {{ $assignment->jumlah_benar }}/{{ $assignment->jumlah_soal }} soal benar ({{ $assignment->persentase_benar }}%)
                        </p>
                    </div>

                  

                    <!-- Detail Jawaban -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Detail Jawaban</h6>
                        </div>
                        <div class="card-body">
                            @foreach($assignment->hasilKuis as $index => $hasil)
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0">Soal {{ $index + 1 }} - {{ $hasil->kuis->aspek->nama_aspek }}</h6>
                                        <span class="badge {{ $hasil->apakah_benar ? 'badge-success' : 'badge-danger' }}">
                                            {{ $hasil->apakah_benar ? 'Benar' : 'Salah' }}
                                        </span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Pertanyaan:</strong>
                                        <div class="mt-1 p-3 bg-light rounded">{!! nl2br(e($hasil->kuis->konten_kuis)) !!}</div>
                                    </div>

                                    @if($hasil->kuis->lampiran_path)
                                        <div class="mb-3">
                                            @if($hasil->kuis->tipe_lampiran === 'audio')
                                                <audio controls style="width: 100%" preload="auto">
                                                    <source src="{{ asset('storage/' . $hasil->kuis->lampiran_path) }}" type="audio/mpeg">
                                                </audio>
                                            @elseif($hasil->kuis->tipe_lampiran === 'image')
                                                <img src="{{ asset('storage/' . $hasil->kuis->lampiran_path) }}" class="img-fluid" alt="Lampiran" style="max-height: 300px;">
                                            @endif
                                        </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Jawaban Anda:</strong> 
                                            <span class="text-{{ $hasil->apakah_benar ? 'success' : 'danger' }}">
                                                @php
                                                    $opsiArray = $hasil->kuis->opsi_jawaban ?? [];
                                                    $jawabanIndex = (int) $hasil->jawaban_pengguna;
                                                    $jawabanText = isset($opsiArray[$jawabanIndex]) ? $opsiArray[$jawabanIndex] : $hasil->jawaban_pengguna;
                                                @endphp
                                                {{ $jawabanText ?: '-' }}
                                            </span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Jawaban Benar:</strong> 
                                            @php
                                                $kunciIndex = (int) $hasil->kuis->jawaban_benar;
                                                $kunciText = isset($opsiArray[$kunciIndex]) ? $opsiArray[$kunciIndex] : 'Index ' . $kunciIndex;
                                            @endphp
                                            <span class="text-success">{{ $kunciText }}</span>
                                        </div>
                                    </div>

                                    @if(!$hasil->apakah_benar && $hasil->kuis->penjelasan)
                                        <div class="mt-3">
                                            <strong>Penjelasan:</strong>
                                            <div class="mt-1 p-3 bg-info-light rounded">{!! nl2br(e($hasil->kuis->penjelasan)) !!}</div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                @else
                    <!-- FORM KERJAKAN QUIZ -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Paket Kuis {{ ucfirst($assignment->tingkat_kesulitan) }}</strong> - {{ $assignment->hasilKuis->count() }} soal
                    </div>

                    <form action="{{ route('trainee.kuis.submit', $assignment->id_assignment) }}" method="POST" id="quizForm">
                        @csrf
                        @foreach($assignment->hasilKuis as $index => $hasil)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Soal {{ $index + 1 }} - {{ $hasil->kuis->aspek->nama_aspek }}</h6>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="kuis_id[]" value="{{ $hasil->id_kuis }}">
                                    
                                    <div class="mb-3">
                                        <div class="p-3 bg-light rounded">{!! nl2br(e($hasil->kuis->konten_kuis)) !!}</div>
                                    </div>

                                    @if($hasil->kuis->lampiran_path)
                                        <div class="mb-3">
                                            @if($hasil->kuis->tipe_lampiran === 'audio')
                                                <div class="alert alert-secondary">
                                                    <i class="fas fa-music mr-2"></i>
                                                    <strong>Audio:</strong> Silakan putar audio berikut
                                                </div>
                                                <audio controls style="width: 100%" preload="auto">
                                                    <source src="{{ asset('storage/' . $hasil->kuis->lampiran_path) }}" type="audio/mpeg">
                                                </audio>
                                            @elseif($hasil->kuis->tipe_lampiran === 'image')
                                                <img src="{{ asset('storage/' . $hasil->kuis->lampiran_path) }}" class="img-fluid" alt="Lampiran" style="max-height: 300px;">
                                            @endif
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <label><strong>Jawaban:</strong></label>
                                        @if($hasil->kuis->opsi_jawaban && is_array($hasil->kuis->opsi_jawaban))
                                            @foreach($hasil->kuis->opsi_jawaban as $indexOpsi => $opsi)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                           name="jawaban[{{ $hasil->id_kuis }}]" 
                                                           value="{{ $indexOpsi }}" required>
                                                    <label class="form-check-label">{{ $opsi }}</label>
                                                </div>
                                            @endforeach
                                        @else
                                            <input type="text" class="form-control" 
                                                   name="jawaban[{{ $hasil->id_kuis }}]" 
                                                   placeholder="Masukkan jawaban Anda" required>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane mr-2"></i> Submit Jawaban
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
