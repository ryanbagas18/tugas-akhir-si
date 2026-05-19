@extends('layouts.app')
@section('title', 'Form Penilaian')
@section('page_title', 'Form Penilaian Trainee')

@section('content')
<form action="{{ route('admin.penilaian.update', ['id_jadwal' => $jadwal->id_jadwal, 'id_trainee' => $trainee->id_trainee]) }}" method="POST">
    @csrf
    @method('PUT') 
    
    <div class="row">
        {{-- PANEL KIRI: INFO PESERTA & TOMBOL SIMPAN --}}
        <div class="col-md-4">
            <div class="card shadow mb-3">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">Data Peserta</h6>
                </div>
                <div class="card-body">
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark mb-1">Nama Lengkap</label>
                        <input type="text" class="form-control mb-3" 
                               value="{{ $trainee->user->name ?? '-' }}" 
                               readonly>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark mb-1">Fakultas</label>
                        <input type="text" class="form-control mb-3" 
                               value="{{ $trainee->pendaftaran->fakultas }}" 
                               readonly>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark mb-1">Pengalaman Musik</label>
                        <input type="text" class="form-control mb-3" 
                               value="{{ $trainee->pendaftaran->pengalaman_musik }}" 
                               readonly>
                    </div>                    
                    <hr>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="auto_assign" id="autoAssign" checked>
                        <label class="form-check-label" for="autoAssign">
                            Berikan kuis latihan otomatis berdasarkan aspek terlemah
                        </label>
                    </div>

                    {{-- INPUTAN BARU DI SINI --}}
                    <div class="form-group mb-3" id="jumlahSoalContainer">
                        <label class="font-weight-bold text-dark mb-1">Jumlah Soal yang Diambil per Aspek</label>
                        <div class="input-group">
                            <input type="number" 
                                   name="jumlah_soal_per_aspek" 
                                   class="form-control" 
                                   min="1" 
                                   max="15" 
                                   value="1"
                                   required>
                            <div class="input-group-append">
                                <span class="input-group-text">soal</span>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Sistem akan mengambil <strong>jumlah soal ini secara random</strong> dari bank soal 
                            untuk setiap aspek yang nilainya di bawah 90.
                            <br>
                            <span id="infoDetail" class="text-info"></span>
                        </small>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>

                    <a href="{{ route('admin.penilaian.show', $jadwal->id_jadwal) }}" class="btn btn-secondary btn-block mt-2">Batal / Kembali</a>
                </div>
            </div>
        </div>


        
        {{-- PANEL KANAN: LEMBAR PENILAIAN (FINAL BLUE ACCENTS) --}}
<div class="col-md-8">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Lembar Penilaian Audisi</h6>
        </div>
        <div class="card-body">

            <div class="mb-4">
                <h5 class="font-weight-bold mb-3">Kelompok Suara</h5>

                <div class="row">
                    {{-- Klasifikasi Suara --}}
                    <div class="col-12 mb-3">
                        <select name="jenis_suara" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach(['Sopran', 'Alto', 'Tenor', 'Bass'] as $suara)
                                <option value="{{ $suara }}" {{ $trainee->jenis_suara == $suara ? 'selected' : '' }}>
                                    {{ $suara }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <label class="font-weight-bold text-dark">Range Aktual</label>
                        <input type="text" name="range_note" class="form-control" 
                               placeholder="Contoh: A3 - G5" 
                               value="{{ $trainee->range_suara }}" required>
                        <small class="text-muted">Masukkan not terendah dan tertinggi yang berhasil dicapai peserta.</small>
                    </div>
                </div>
            </div>

            {{-- ITEM PENILAIAN --}}
            @foreach($kategoris as $kategori)
                @if($kategori->aspeks->count() > 0)
                    <div class="mb-4 pt-3 border-top">
                        {{-- Judul Kategori --}}
                        <h5 class="font-weight-bold mb-3">
                            {{ $loop->iteration }}. {{ $kategori->nama_kategori }}
                        </h5>

                        {{-- INPUT JUDUL LAGU --}}
                        @if($kategori->butuh_judul_lagu)
                            <div class="form-group mb-4 pl-2">
                                <label class="font-weight-bold text-dark">Judul Lagu yang Dibawakan</label>
                                <input type="text" 
                                       name="judul_lagu_kategori[{{ $kategori->id_kategori_penilaian }}]" 
                                       class="form-control" 
                                       placeholder="Masukkan judul lagu..." 
                                       value="{{ $laguTersimpan[$kategori->id_kategori_penilaian] ?? '' }}" 
                                       required>
                            </div>
                        @endif
                        
                        <div class="row">
                            @foreach($kategori->aspeks as $aspek)
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 border rounded h-100 bg-white">
                                        <label class="font-weight-bold text-dark mb-1">{{ $aspek->nama_aspek }}</label>
                                        
                                        @if($aspek->deskripsi)
                                            <small class="d-block text-muted mb-2">{{ $aspek->deskripsi }}</small>
                                        @endif

                                        @php
                                            $oldVal = $existingNilai->where('id_aspek', $aspek->id_aspek)->first();
                                            $nilai = $oldVal ? $oldVal->nilai : '';
                                            $catatan = $oldVal ? $oldVal->catatan : '';
                                        @endphp

                                        @if($aspek->nilai_maksimal > 0)
                                            {{-- INPUT NILAI ANGKA --}}
                                            <div class="d-flex align-items-center mt-2">
                                                <input type="number" name="nilai[{{ $aspek->id_aspek }}]" 
                                                       class="form-control text-center mr-2" 
                                                       placeholder="0" min="0" max="{{ $aspek->nilai_maksimal }}" 
                                                       value="{{ $nilai }}" required>
                                                
                                                <span class="text-muted">/ {{ $aspek->nilai_maksimal }}</span>
                                            </div>
                                        @else
                                            {{-- INPUT DESKRIPTIF --}}
                                            <input type="hidden" name="nilai[{{ $aspek->id_aspek }}]" value="0">
                                            <textarea name="catatan_aspek[{{ $aspek->id_aspek }}]" 
                                                      class="form-control mt-2" rows="2" 
                                                      placeholder="Catatan..." required>{{ $catatan }}</textarea>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach


            <div class="form-group mt-4">
                <label class="font-weight-bold">Catatan Tambahan (General)</label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan umum untuk peserta ini...">{{ optional($existingNilai->first())->catatan }}</textarea>
            </div>

        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('autoAssign');
    const container = document.getElementById('jumlahSoalContainer');
    const input = document.querySelector('input[name="jumlah_soal_per_aspek"]');
    const info = document.getElementById('infoDetail');
    
    // Sembunyikan input jika checkbox tidak dicentang
    function toggleInput() {
        if (checkbox.checked) {
            container.style.display = 'block';
            input.required = true;
            updateInfo();
        } else {
            container.style.display = 'none';
            input.required = false;
            info.textContent = '';
        }
    }
    
    // Update info detail
    function updateInfo() {
        const jumlahSoal = parseInt(input.value) || 1;
        // Ini contoh, bisa diganti dengan data real dari controller
        const aspekLemah = 4; // Misal ada 4 aspek lemah
        const tingkatKesulitan = 3; // Misal dapat 3 tingkat (mudah, sedang, sulit)
        
        const totalSoal = aspekLemah * jumlahSoal * tingkatKesulitan;
        info.textContent = `Contoh: Jika ada ${aspekLemah} aspek lemah dan dapat ${tingkatKesulitan} tingkat kesulitan, maka total soal = ${totalSoal} soal.`;
    }
    
    // Event listeners
    checkbox.addEventListener('change', toggleInput);
    input.addEventListener('input', updateInfo);
    
    // Jalankan saat pertama load
    toggleInput();
});
</script>
@endpush