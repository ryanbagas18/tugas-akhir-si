@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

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

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                </div>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-user-circle mr-2"></i>Profil Saya
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold mb-3">Informasi Akun</h6>
                        
                        <div class="form-group">
                            <label><strong>Username (NRP)</strong></label>
                            <input type="text" class="form-control" value="{{ $user->username }}" readonly>
                        </div>

                        <div class="form-group">
                            <label><strong>Role</strong></label>
                            <input type="text" class="form-control" value="{{ ucfirst(str_replace('_', ' ', optional($user->userRole)->peran ?? 'User')) }}" readonly>
                        </div>

                        <div class="form-group">
                            <label><strong>Status Akun</strong></label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->status_akun) }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold mb-3">Ganti Password</h6>
                        
                        <form action="{{ route('profil.update.password') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <label>Password Saat Ini <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>

                            <div class="form-group">
                                <label>Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>

                            <div class="form-group">
                                <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key mr-2"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>

                @if($user->anggota)
                    <hr class="my-4">
                    <h6 class="text-primary font-weight-bold mb-3">Informasi Pribadi</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Nama Lengkap</strong></label>
                                <input type="text" class="form-control" value="{{ $user->anggota->nama_lengkap ?? '' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Email</strong></label>
                                <input type="email" class="form-control" value="{{ $user->anggota->email ?? '' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>No. HP</strong></label>
                                <input type="text" class="form-control" value="{{ $user->anggota->nomor_telepon ?? '' }}" readonly>
                            </div>
                        </div>
                    </div>
                @endif

                @if($user->trainee)
                    <hr class="my-4">
                    <h6 class="text-primary font-weight-bold mb-3">Informasi Trainee</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Status</strong></label>
                                <input type="text" class="form-control" value="{{ ucfirst($user->trainee->status) }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Periode</strong></label>
                                <input type="text" class="form-control" value="{{ $user->trainee->periode->nama_periode ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
