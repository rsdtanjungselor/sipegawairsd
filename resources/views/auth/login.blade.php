@extends('layouts.auth') {{-- Gunakan layout khusus auth seperti SB Admin 2 --}}

@section('content')
<div class="container">
    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row -->
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-login-image" 
                             style="background-image: url('{{ asset('images/login-bg.jpg') }}'); background-size: cover;"></div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900 mb-2">Selamat Datang!</h1>
                                    <p class="mb-4">Silakan login untuk masuk ke SI-Pegawai RSD.</p>
                                </div>

                                {{-- Session Status --}}
                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    {{-- Email --}}
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                               name="email" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        
                                        <div class="input-group">
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" required>

                                            <span class="input-group-text bg-white" style="cursor: pointer" onclick="togglePasswordVisibility()">
                                                <i class="fas fa-eye-slash" id="togglePasswordIcon"></i>
                                            </span>
                                        </div>

                                        {{-- Error feedback --}}
                                        @error('password')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <script>
                                        function togglePasswordVisibility() {
                                            const passwordInput = document.getElementById('password');
                                            const icon = document.getElementById('togglePasswordIcon');
                                            const isPassword = passwordInput.type === 'password';

                                            passwordInput.type = isPassword ? 'text' : 'password';
                                            icon.classList.toggle('fa-eye');
                                            icon.classList.toggle('fa-eye-slash');
                                        }
                                    </script>


                                    {{-- Remember Me --}}
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox small">
                                            <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                            <label class="custom-control-label" for="remember">Ingat Saya</label>
                                        </div>
                                    </div>

                                    {{-- Submit Button --}}
                                    <button type="submit" class="btn btn-primary btn-block">
                                        Login
                                    </button>

                                    {{-- Forgot Password --}}
                                    @if (Route::has('password.request'))
                                        <div class="text-center mt-3">
                                        <a class="small" href="https://wa.me/6282254356304" target="_blank">
                                                Lupa Password? Hubungi Admin
                                            </a>
                                        </div>
                                    @endif
                                </form>

                                <hr>
                                <div class="text-center">
                                    <small class="text-muted">SI-Pegawai RSD © {{ now()->year }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
