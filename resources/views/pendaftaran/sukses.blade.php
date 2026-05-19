@extends('layouts.auth')

@section('title', 'Pendaftaran Berhasil')

@section('content')
    <div class="card card-primary text-center">
        <div class="card-body">
            <h2>Pendaftaran Berhasil!</h2>
            <p class="text-muted">Data kamu sudah tersimpan di sistem kami.</p>

            @if(session('username') && session('password'))
                <div class="alert alert-light border mt-4 text-left">
                    <h6 class="text-dark">Akun Sementara</h6>
                    <p class="mb-1"><strong>Username:</strong> {{ session('username') }}</p>
                    <p class="mb-0"><strong>Password:</strong> {{ session('password') }}</p>
                </div>
            @endif

            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block mt-4">Kembali ke Login</a>
            <a href="{{ route('pendaftaran.form') }}" class="btn btn-outline-secondary btn-block mt-2">Isi Form Lagi</a>
        </div>
    </div>
@endsection