@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="card card-primary">
  <div class="card-header"><h4>Login Sistem</h4></div>

  <div class="card-body">
    @if(session('error'))
      <div class="alert alert-danger">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf

      <div class="form-group">
        <label for="email">Username</label>
        <input id="email" type="text" class="form-control" name="login" tabindex="1" required autofocus>
      </div>

      <div class="form-group">
        <div class="d-block">
            <label for="password" class="control-label">Password</label>
        </div>
        <input id="password" type="password" class="form-control" name="password" tabindex="2" required>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
          Masuk
        </button>
      </div>
    </form>

  </div>
</div>

<div class="mt-5 text-muted text-center">
  Belum punya akun? <a href="{{ route('pendaftaran.form') }}">Daftar Menjadi Trainee</a>
</div>
@endsection