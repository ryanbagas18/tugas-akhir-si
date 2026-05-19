@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')
@section('page_title', 'Pendaftaran Akun Trainee')

@section('custom_css')
<style>
    /* menghilangkan panah atas bawah di input number */
    /* Untuk Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    /* Untuk Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h4>Isi Data Diri Anda</h4>
            </div>
            <div class="card-body">
                
                <p class="text-muted mb-4">
                    Isi data diri di bawah ini dengan benar. Akun akan dibuatkan otomatis setelah Anda mendaftar.
                </p>

                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pendaftaran.submit') }}" method="POST" novalidate>
                    @csrf

                    <div class="form-group">
                        <label>NRP</label>
                        <input type="text" name="nrp" id="nrp" class="form-control" required placeholder="Contoh: 160724000" value="{{ old('nrp') }}" autocomplete="off">
                        <div id="nrp-feedback" class="d-block"></div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap') }}">
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>
                        <div class="form-group col-6">
                            <label>Nomor WhatsApp</label>
                            <input type="number" name="nomor_telepon" class="form-control" required value="{{ old('nomor_telepon') }}" placeholder="081xxxxx">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fakultas</label>
                        <select name="fakultas" class="form-control selectric">
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach($list_fakultas as $fakultas)
                                <option value="{{ $fakultas }}" {{ old('fakultas') == $fakultas ? 'selected' : '' }}>
                                    {{ $fakultas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pengalaman Musik</label>
                        <textarea name="pengalaman_musik" class="form-control" rows="3" placeholder="Pengalaman paduan suara atau alat musik (jika ada)">{{ old('pengalaman_musik') }}</textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="btn-submit">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 text-center">
    <a href="{{ route('login') }}">Sudah punya akun? Login disini</a>
</div>
@endsection


<!-- cek nrp -->
@section('custom_js')
<script>
    $(document).ready(function() {
        var delayTimer;

        $('#nrp').on('keyup', function() {
            var nrp = $(this).val();
            var feedback = $('#nrp-feedback');
            var inputField = $(this);
            var btnSubmit = $('#btn-submit');

            // Reset tampilan awal saat mengetik (selalu bersih dulu)
            clearTimeout(delayTimer);
            inputField.removeClass('is-valid is-invalid'); // Hapus border merah/hijau
            feedback.html('').removeClass('invalid-feedback valid-feedback text-success text-danger'); // Hapus teks
            btnSubmit.prop('disabled', false); // Tombol aktif default

            if (nrp.length >= 9) {
                delayTimer = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('check.nrp') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            nrp: nrp
                        },
                        success: function(response) {
                            // Hapus loading indicator (jika ada)
                            feedback.html(''); 

                            if (response.status === 'taken') {
                                // KASUS 1: NRP SUDAH TERDAFTAR
                                // Tampilkan error merah & disable tombol
                                inputField.addClass('is-invalid');
                                feedback.html('<strong><i class="fas fa-times"></i> ' + response.message + '</strong>').addClass('invalid-feedback');
                                btnSubmit.prop('disabled', true);
                            } else {
                                // KASUS 2: NRP BARU (AVAILABLE)
                                // Pastikan bersih: Hapus class is-valid/is-invalid
                                inputField.removeClass('is-valid is-invalid');
                                // Kosongkan pesan feedback (TIDAK ADA "NRP Tersedia")
                                feedback.html(''); 
                                // Pastikan tombol bisa diklik
                                btnSubmit.prop('disabled', false); 
                            }
                        },
                        error: function() {
                            console.log('Error checking NRP');
                            // Jika error koneksi, biarkan user mencoba submit (validasi server akan menangani nanti)
                        }
                    });
                }, 500); // Delay 0.5 detik
            }
        });
    });
</script>
@endsection