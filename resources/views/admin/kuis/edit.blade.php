@extends('layouts.app')

@section('title', 'Edit Kuis')
@section('page_title', 'Edit Kuis')

@section('content')
<div class="row">
    <div class="col-12">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit Kuis</h4>
                <a href="{{ route('admin.kuis.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kuis.update', $kuis->id_kuis) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Kuis</label>
                        <input type="text" name="judul_kuis" value="{{ old('judul_kuis', $kuis->judul_kuis) }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Aspek Penilaian</label>
                        <select name="id_aspek" id="id_aspek" class="form-control" required>
                            <option value="">- Pilih Aspek -</option>
                            @foreach($aspeks as $aspek)
                                <option value="{{ $aspek->id_aspek }}" {{ old('id_aspek', $kuis->id_aspek) == $aspek->id_aspek ? 'selected' : '' }}>
                                    {{ $aspek->nama_aspek }} ({{ $aspek->kategori->nama_kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tingkat Kesulitan</label>
                        <select name="tingkat_kesulitan" class="form-control" required>
                            <option value="mudah" {{ old('tingkat_kesulitan', $kuis->tingkat_kesulitan) == 'mudah' ? 'selected' : '' }}>Mudah</option>
                            <option value="sedang" {{ old('tingkat_kesulitan', $kuis->tingkat_kesulitan) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="sulit" {{ old('tingkat_kesulitan', $kuis->tingkat_kesulitan) == 'sulit' ? 'selected' : '' }}>Sulit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Konten Kuis (Teks)</label>
                        <textarea name="konten_kuis" class="form-control" rows="4" required>{{ old('konten_kuis', $kuis->konten_kuis) }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tipe Lampiran (Opsional)</label>
                            <select name="tipe_lampiran" class="form-control">
                                <option value="" {{ old('tipe_lampiran', $kuis->tipe_lampiran) ? '' : 'selected' }}>- Tanpa Lampiran -</option>
                                <option value="audio" {{ old('tipe_lampiran', $kuis->tipe_lampiran) == 'audio' ? 'selected' : '' }}>Audio (MP3)</option>
                                <option value="image" {{ old('tipe_lampiran', $kuis->tipe_lampiran) == 'image' ? 'selected' : '' }}>Gambar</option>
                            </select>
                        </div>
                        <div class="form-group col-md-8">
                            <label>Upload Lampiran (Opsional)</label>
                            <input type="file" name="lampiran" class="form-control">
                            @if($kuis->lampiran_path)
                                <small class="text-muted">Lampiran saat ini: {{ $kuis->lampiran_path }}</small>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Opsi Jawaban</label>
                        <div class="alert alert-info small mb-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Petunjuk:</strong> Pilih salah satu opsi sebagai jawaban benar dengan mengklik radio button di kiri.
                        </div>
                        
                        <div class="alert alert-warning small mb-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            <strong>Tips Pengisian:</strong><br>
                            • <strong>Multiple Choice:</strong> Isi semua 4 opsi (A, B, C, D)<br>
                            • <strong>True/False:</strong> Isi hanya 2 opsi pertama (A, B) saja<br>
                            • <strong>Audio Identification:</strong> Isi semua 4 opsi (A, B, C, D)<br>
                            • Opsi yang kosong tidak akan ditampilkan ke trainee
                        </div>
                        
                        {{-- Get existing options --}}
                        @php
                            $opsiArray = is_array($kuis->opsi_jawaban) ? $kuis->opsi_jawaban : [];
                            $correctIndex = $kuis->jawaban_benar ?? 0;
                        @endphp
                        
                        {{-- Opsi A --}}
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="jawaban_0" name="jawaban_benar" value="0" class="custom-control-input" {{ $correctIndex == 0 ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="jawaban_0"></label>
                                    </div>
                                </div>
                                <span class="input-group-text bg-primary text-white font-weight-bold">A</span>
                            </div>
                            <input type="text" name="opsi[]" class="form-control" placeholder="Masukkan opsi A" value="{{ $opsiArray[0] ?? '' }}" required>
                        </div>

                        {{-- Opsi B --}}
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="jawaban_1" name="jawaban_benar" value="1" class="custom-control-input" {{ $correctIndex == 1 ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="jawaban_1"></label>
                                    </div>
                                </div>
                                <span class="input-group-text bg-primary text-white font-weight-bold">B</span>
                            </div>
                            <input type="text" name="opsi[]" class="form-control" placeholder="Masukkan opsi B" value="{{ $opsiArray[1] ?? '' }}" required>
                        </div>

                        {{-- Opsi C --}}
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="jawaban_2" name="jawaban_benar" value="2" class="custom-control-input" {{ $correctIndex == 2 ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="jawaban_2"></label>
                                    </div>
                                </div>
                                <span class="input-group-text bg-primary text-white font-weight-bold">C</span>
                            </div>
                            <input type="text" name="opsi[]" class="form-control" placeholder="Masukkan opsi C" value="{{ $opsiArray[2] ?? '' }}">
                        </div>

                        {{-- Opsi D --}}
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="jawaban_3" name="jawaban_benar" value="3" class="custom-control-input" {{ $correctIndex == 3 ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="jawaban_3"></label>
                                    </div>
                                </div>
                                <span class="input-group-text bg-primary text-white font-weight-bold">D</span>
                            </div>
                            <input type="text" name="opsi[]" class="form-control" placeholder="Masukkan opsi D" value="{{ $opsiArray[3] ?? '' }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Penjelasan (Opsional)</label>
                        <textarea name="penjelasan" class="form-control" rows="3">{{ old('penjelasan', $kuis->penjelasan) }}</textarea>
                    </div>

                    <button class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
