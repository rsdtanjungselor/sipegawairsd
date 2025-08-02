<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Branding -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-hospital-alt"></i>
        </div>
        <div class="sidebar-brand-text mx-2">SI-PegawaiRSD</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Admin only -->
  
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('pegawai.index') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Data Pegawai</span>
        </a>
    </li>

    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('organisasi.index') }}">
            <i class="fas fa-fw fa-sitemap"></i>
            <span>Struktur Organisasi</span>
        </a>
    </li>

    @role('Admin')   {{-- atau @can('view laporan') --}}
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('laporan.rekap') }}">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Laporan Rekap</span>
        </a>
    </li>
    @endrole

<!--     
    @php
        $user = auth()->user();
        $statusPegawai = $user->status_pegawai ?? null;
    @endphp

    @if ($user->hasRole('Admin') || in_array($statusPegawai, ['PNS', 'PPPK']))
        <li class="nav-item transition">
            <a class="nav-link" href="{{ route('kgb.index') }}">
                <i class="fas fa-fw fa-coins"></i>
                <span>KGB</span>
            </a>
        </li>
    @endif -->


   

    @role('Admin')
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('str-sip.index') }}">
            <i class="fas fa-fw fa-notes-medical"></i>
            <span>STR/SIP</span>
        </a>
    </li>
    @endrole

    @role('Admin')
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('pengajuan-sip.index') }}">
            <i class="fas fa-file-signature"></i>
            <span>Pengajuan SIP</span>

            {{-- BADGE NOTIFIKASI --}}
            @if(!empty($sipPending))
            <span class="badge bg-danger text-white rounded-circle d-inline-block text-center"
                style="min-width: 22px; height: 22px; font-size: 11px; line-height: 22px;">
                {{ $sipPending }}
            </span>

            @endif
        </a>
    </li>
    @endrole

    @auth
    <li class="nav-item transition">
        <a class="nav-link d-flex align-items-center" href="{{ route('cuti.index') }}">
            <i class="fas fa-fw fa-calendar-alt me-1"></i>
            <span class="d-inline-flex align-items-center position-relative">
                Pengajuan Cuti
                @if ($jumlahNotifCuti > 0)
                    <span class="badge rounded bg-danger text-white ms-2">
                        {{ $jumlahNotifCuti }}
                    </span>
                @endif
            </span>
        </a>
    </li>



    @endauth


  

    <!-- Semua user login (pegawai, direktur, kepala, dsb) -->
    @auth
    <li class="nav-item transition">
        <a class="nav-link" href="{{ route('pegawai.profile') }}">
            <i class="fas fa-fw fa-user-circle"></i>
            <span>Profil Saya</span>
        </a>
    </li>
    @endauth

    


    <hr class="sidebar-divider mt-4">

    <!-- Tombol Logout -->
    <li class="nav-item transition">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link btn btn-link text-white text-start w-100">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </li>

</ul>

<style>
     .btn-notif-container {
        position: relative;
        display: inline-block;
    }

    .btn-notif-container .badge {
        font-size: 0.65rem;
        padding: 0.4em 0.5em;
    }
    .nav-item.transition {
        transition: transform 0.2s ease, background-color 0.3s ease;
    }

    .nav-item.transition:hover {
        background-color: rgba(255, 255, 255, 0.1);
        transform: translateX(4px);
    }

    .nav-link i {
        transition: transform 0.3s ease;
    }

    .nav-item.transition:hover i {
        transform: rotate(4deg) scale(1.1);
        color: #f8f9fc;
    }

    .sidebar .nav-link.active {
        background-color: #4e73df;
        color: #fff;
        font-weight: bold;
    }

    .sidebar .nav-link.active i {
        color: #fff;
    }

    .sidebar-brand-icon {
        animation: floatBrand 3s ease-in-out infinite;
    }

    @keyframes floatBrand {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    
</style>

