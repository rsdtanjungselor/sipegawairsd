<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'SI-PEGAWAIRSD')</title>

    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    @endpush
    
    @stack('styles')
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
</head>

<style>
    /* ... style Anda yang lain tidak diubah ... */
    .pagination { flex-wrap: wrap; gap: 0.5rem; }
    .pagination .page-item .page-link { padding: 0.4rem 0.75rem; font-size: 0.875rem; }
    html, body { margin: 0; padding: 0; }
    .sidebar { position: fixed; top: 0; left: 0; width: 220px; height: 100%; overflow-y: auto; z-index: 1000; }
    .navbar { position: fixed; top: 0; left: 220px; width: calc(100% - 220px); z-index: 999; }
    #content { padding-top: 70px; margin-left: 230px; }
</style>

<body id="page-top">
    <div id="wrapper">
        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                {{-- Topbar --}}
                @include('layouts.partials.topbar')
                <div class="container-fluid pt-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
            {{-- Footer --}}
            @include('layouts.partials.footer')
        </div>
    </div>

    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi semua elemen select dengan kelas .select2-searchable
            $('.select2-searchable').select2({
                theme: "bootstrap-5", // Gunakan tema agar tampilan sesuai Bootstrap 5
                placeholder: 'Pilih salah satu', // Teks default
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            });
        });
    </script>

    @stack('scripts')
    @yield('scripts')
</body>
</html>