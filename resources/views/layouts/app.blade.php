<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>@yield('title') &mdash; UBAYA Choir</title>

  {{-- CSS Libraries --}}
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  {{-- FontAwesome 5.15.4 --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  {{-- Template Styles --}}
  <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('template/css/components.css') }}">
  
  {{-- CSRF Token --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  @yield('custom_css')
  @stack('styles')
</head>

<body>
  <div id="app">
    <div class="main-wrapper">
      
      {{-- NAVBAR --}}
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <form class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
          </ul>
        </form>
        <ul class="navbar-nav navbar-right">
          @auth
            <li class="dropdown">
              <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <div class="d-sm-none d-lg-inline-block">Hi, {{ Auth::user()->name }}</div>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-title">Menu Pengguna</div>
                <a href="{{ route('profil') }}" class="dropdown-item has-icon">
                  <i class="fas fa-user-circle"></i> Profil Saya
                </a>
                <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
              </div>
            </li>
          @else
            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link font-weight-bold">Login</a></li>
          @endauth
        </ul>
      </nav>

      {{-- SIDEBAR --}}
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="/">UBAYA CHOIR</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="/">UC</a>
          </div>
          
          <ul class="sidebar-menu">

        {{-- DASHBOARD --}}
        <li class="menu-header">Dashboard</li>
        <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="/dashboard"><i class="fas fa-home"></i> <span>Beranda</span></a>
        </li>

        @auth
          {{-- RAPOR --}}
          <li class="{{ Request::routeIs('rapor.*') ? 'active' : '' }}">
              @if(optional(Auth::user()->userRole)->peran == 'trainee')
                  <a class="nav-link" href="{{ route('rapor.index') }}"><i class="fas fa-file-alt"></i> <span>Rapor Saya</span></a>
              @else
                  <a class="nav-link" href="{{ route('rapor.list') }}"><i class="fas fa-file-alt"></i> <span>Rapor Trainee</span></a>
              @endif
          </li>

          {{-- ADMIN & DIVISI PELATIHAN & PELATIH --}}
          @if(optional(Auth::user()->userRole)->peran == 'admin' || optional(Auth::user()->userRole)->peran == 'divisi_pelatihan')
          

              <li class="menu-header">Kegiatan Audisi</li>
              <li class="{{ Request::routeIs('admin.aspek.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.aspek.index') }}"><i class="fas fa-sliders-h"></i> <span>Aspek & Bobot</span></a>
              </li>
              <!-- <li class="{{ Request::routeIs('admin.jadwal.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.jadwal.index') }}"><i class="fas fa-calendar-alt"></i> <span>Jadwal Audisi</span></a>
              </li> -->
              <li class="{{ Request::routeIs('admin.periode.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.periode.index') }}"><i class="fas fa-calendar-alt"></i> <span>Periode & Jadwal Audisi</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.penilaian.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.penilaian.index') }}"><i class="fas fa-microphone-alt"></i> <span>Penilaian & SAW</span></a>
              </li>

              <li class="menu-header">Divisi Pelatihan</li>

              <li class="{{ Request::routeIs('admin.latihan.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.latihan.index') }}"><i class="fas fa-calendar-alt"></i> <span>Jadwal Latihan</span></a>
              </li>

              <li class="{{ Request::routeIs('admin.periode_latihan.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.periode_latihan.index') }}"><i class="fas fa-calendar-week"></i> <span>Kelola Periode Latihan</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.latihan.grafik*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.latihan.grafik_latest') }}"><i class="fas fa-chart-bar"></i> <span>Grafik Realisasi</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.materi.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.materi.index') }}"><i class="fas fa-music"></i> <span>Bank Materi Lagu</span></a>
              </li>

              <li class="menu-header">Kegiatan Kuis</li>
              <li class="{{ Request::routeIs('admin.kuis.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.kuis.index') }}"><i class="fas fa-question-circle"></i> <span>Bank Kuis</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.kuis-assignments.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.kuis-assignments.index') }}"><i class="fas fa-tasks"></i> <span>Penugasan Kuis</span></a>
              </li>

              <li class="menu-header">Keanggotaan</li>
              <li class="{{ Request::routeIs('admin.presensi.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.presensi.index') }}">
                      <i class="fas fa-users"></i> <span>Data Presensi</span>
                  </a>
              </li>

              <li class="{{ Request::routeIs('admin.anggota.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.anggota.index') }}"><i class="fas fa-user-friends"></i> <span>Data Anggota</span></a>
              </li>
          @endif

          {{-- KHUSUS PELATIH (ROLE TERBATAS) --}}
          @if(optional(Auth::user()->userRole)->peran == 'pelatih')
              <li class="menu-header">Monitoring Pelatihan</li>
              <li class="{{ Request::routeIs('admin.latihan.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.latihan.index') }}"><i class="fas fa-calendar-alt"></i> <span>Jadwal Latihan</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.materi.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.materi.index') }}"><i class="fas fa-music"></i> <span>Bank Materi Lagu</span></a>
              </li>
              <li class="{{ Request::routeIs('admin.latihan.grafik*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.latihan.grafik_latest') }}"><i class="fas fa-chart-bar"></i> <span>Grafik Realisasi</span></a>
              </li>
          @endif

          {{-- Admin, Keanggotaan --}}
          @if(in_array(optional(Auth::user()->userRole)->peran, ['divisi_keanggotaan']))

          <li class="menu-header">Operasional Audisi</li>
          <li class="{{ Request::routeIs('admin.penilaian.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.penilaian.index') }}">
                      <i class="fas fa-desktop"></i> <span>Monitoring Audisi</span>
                  </a>
              </li>

              <li class="menu-header">Manajemen Data</li>

              <li class="{{ Request::routeIs('admin.presensi.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.presensi.index') }}">
                      <i class="fas fa-users"></i> <span>Data Presensi</span>
                  </a>
              </li>

              <li class="{{ Request::routeIs('admin.anggota.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.anggota.index') }}"><i class="fas fa-user-friends"></i> <span>Data Anggota</span></a>
              </li>
          @endif

          {{-- AREA TRAINEE --}}
          @if(optional(Auth::user()->userRole)->peran == 'trainee')
              <li class="menu-header">Audisi Saya</li>
              <li class="{{ Request::routeIs('trainee.booking.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('trainee.booking.index') }}"><i class="fas fa-calendar-check"></i> <span>Pilih Jadwal</span></a>
              </li>
              <li class="menu-header">Latihan</li>
              <li class="{{ Request::routeIs('trainee.latihan.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('trainee.latihan.index') }}"><i class="fas fa-calendar-alt"></i> <span>Jadwal Latihan</span></a>
              </li>
              <li class="menu-header">Kuis</li>
              <li class="{{ Request::routeIs('trainee.kuis.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('trainee.kuis.index') }}"><i class="fas fa-question-circle"></i> <span>Kuis</span></a>
              </li>
          @endif

        @else
          <li class="menu-header">Pendaftaran</li>
          <li class="{{ Request::routeIs('pendaftaran.*') ? 'active' : '' }}">
              <a class="nav-link" href="{{ route('pendaftaran.form') }}"><i class="far fa-file-alt"></i> <span>Daftar Baru</span></a>
          </li>
        @endauth
      </ul>
        </aside>
      </div>

      {{-- MAIN CONTENT --}}
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>@yield('page_title')</h1>
          </div>
          <div class="section-body">
             @yield('content')
          </div>
        </section>
      </div>

      <footer class="main-footer">
        <div class="footer-left">Copyright &copy; UBAYA Choir 2026</div>
      </footer>
    </div>
  </div>

  @yield('modals')

  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
  <script src="{{ asset('template/js/stisla.js') }}"></script>
  <script src="{{ asset('template/js/scripts.js') }}"></script>
  <script src="{{ asset('template/js/custom.js') }}"></script>
  @yield('custom_js')
  @stack('scripts')
</body>
</html>