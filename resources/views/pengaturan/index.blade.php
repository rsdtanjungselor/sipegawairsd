@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 text-gray-800 fw-bold mb-4">⚙️ Pengaturan Akun</h1>

    {{-- Success alert --}}
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm">
            <i class="fas fa-check-circle fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- Error alert --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-times-circle"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow mb-5">
                <div class="card-header bg-primary text-white py-3">
                    <strong><i class="fas fa-key me-2"></i> Ganti Password</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengaturan.updatePassword') }}">
                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🔒 Password Lama</label>
                            <div class="input-group shadow-sm">
                                <input type="password" name="current_password" class="form-control" id="current_password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🆕 Password Baru</label>
                            <div class="input-group shadow-sm">
                                <input type="password" name="new_password" class="form-control" id="new_password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Konfirmasi Password Baru --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">✅ Konfirmasi Password Baru</label>
                            <div class="input-group shadow-sm">
                                <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password_confirmation">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endpush
