<nav class="navbar navbar-expand bg-white border-bottom shadow-sm px-4 py-2">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-primary d-none d-md-block" href="{{ route('dashboard') }}">
            <i class="fas fa-layer-group me-2"></i> SI-PegawaiRSD
        </a>

        <!-- Toggle untuk mobile -->
        <button class="btn btn-light d-md-none rounded-circle" id="sidebarToggleTop">
            <i class="fas fa-bars text-primary"></i>
        </button>

        <!-- User Dropdown -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-end me-2 d-none d-lg-block">
                        <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                        <small class="text-muted">
                            @php
                                $role = auth()->user()->getRoleNames()->first();
                                $ruangan = auth()->user()->ruangan;
                            @endphp

                            @if ($role === 'Kepala' && $ruangan)
                                Kepala Ruangan {{ $ruangan }}
                            @else
                                {{ $role ?? '-' }}
                            @endif
                        </small>

                    </div>
                    <div class="rounded-circle overflow-hidden shadow-sm" style="width: 40px; height: 40px;">
                        <img src="{{ auth()->user()->foto ? asset('storage/' . auth()->user()->foto) : asset('images/default-user.png') }}"
                             class="w-100 h-100 object-fit-cover" alt="Avatar">
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-3" aria-labelledby="userDropdown" style="min-width: 220px;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 text-dark" href="{{ route('pegawai.profile') }}">
                            <i class="fas fa-user-circle fa-sm fa-fw text-primary"></i> Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 text-dark" href="{{ route('pengaturan.index') }}">
                            <i class="fas fa-cog fa-sm fa-fw text-warning"></i> Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item d-flex align-items-center gap-2 text-danger" type="submit">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>