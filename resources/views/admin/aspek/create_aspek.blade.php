@extends('layouts.app')

@section('title', 'Tambah Aspek Penilaian')
@section('page_title', 'Tambah Aspek Penilaian')

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Tambah Aspek Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.aspek.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori_penilaian" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori_penilaian }}" {{ old('id_kategori_penilaian') == $k->id_kategori_penilaian ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Aspek <span class="text-danger">*</span></label>
                        <input type="text" name="nama_aspek" class="form-control" value="{{ old('nama_aspek') }}" required>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="isDeskriptif" name="is_deskriptif" value="1" {{ old('is_deskriptif') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isDeskriptif">Hanya Deskripsi (Tanpa Nilai Angka)</label>
                        </div>
                        <small class="text-muted">Jika dicentang, nilai maksimal dan bobot tidak wajib.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nilai Max</label>
                                <input type="number" id="nilai_maksimal" name="nilai_maksimal" class="form-control" value="{{ old('nilai_maksimal') }}" min="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bobot (%)</label>
                                {{-- Ditambahkan id="bobot" --}}
                                <input type="number" id="bobot" name="bobot" class="form-control" value="{{ old('bobot') }}" min="0" max="100">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.aspek.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT JAVASCRIPT --}}
{{-- Gunakan @push('scripts') jika layout Anda mendukung stack('scripts'), jika tidak, script ini tetap jalan di sini --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('isDeskriptif');
        const nilaiMaxInput = document.getElementById('nilai_maksimal');
        const bobotInput = document.getElementById('bobot');
        
        // Simpan nilai asli untuk dipulihkan
        let originalNilaiMax = nilaiMaxInput.value || '';
        let originalBobot = bobotInput.value || '';

        // Fungsi untuk mengatur status disabled
        function toggleInputs() {
            if (checkbox.checked) {
                // Jika dicentang, disable input dan kosongkan nilainya
                nilaiMaxInput.disabled = true;
                bobotInput.disabled = true;
                
                // Simpan nilai sebelum dikosongkan
                originalNilaiMax = nilaiMaxInput.value;
                originalBobot = bobotInput.value;
                
                // Kosongkan nilai agar tidak membingungkan user
                nilaiMaxInput.value = '';
                bobotInput.value = '';
            } else {
                // Jika tidak dicentang, enable input
                nilaiMaxInput.disabled = false;
                bobotInput.disabled = false;
                
                // Kembalikan nilai asli jika kosong
                if (!nilaiMaxInput.value) {
                    nilaiMaxInput.value = originalNilaiMax;
                }
                if (!bobotInput.value) {
                    bobotInput.value = originalBobot;
                }
            }
        }

        // Jalankan fungsi saat checkbox diklik (change event)
        checkbox.addEventListener('change', toggleInputs);

        // Jalankan fungsi saat halaman pertama kali dimuat 
        // (penting untuk menangani kondisi old input saat validasi error)
        toggleInputs();
    });
</script>

@endsection