@extends('layouts.app')

@section('title', 'Ubah Password - Play Math')

@section('content')
<div class="min-vh-100 py-4 py-md-5" style="background-color: #f8f9fa;">
    <div class="container-fluid" style="max-width: 600px;">
        <div class="mb-4 mb-md-5">
            <h1 class="fs-2 fw-bold mb-2" style="color: #212529;">Ubah Password</h1>
            <p style="color: #6c757d;">Perbarui password akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 alert alert-danger border rounded-3" style="border-color: #f5c2c7 !important;">
                <h5 class="alert-heading fw-bold mb-2">Terjadi Kesalahan:</h5>
                <ul class="list-unstyled mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm rounded-3 border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div class="mb-4">
                        <label for="current_password" class="form-label fw-semibold">
                            Password Saat Ini
                        </label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control rounded-2 @error('current_password') is-invalid @enderror"
                            required
                        >
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">
                            Password Baru
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control rounded-2 @error('password') is-invalid @enderror"
                            required
                            minlength="8"
                        >
                        <small class="form-text" style="color: #6c757d;">Minimal 8 karakter</small>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control rounded-2 @error('password_confirmation') is-invalid @enderror"
                            required
                            minlength="8"
                        >
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3 pt-3">
                        <button
                            type="submit"
                            class="btn btn-primary flex-grow-1 fw-semibold rounded-2 py-2"
                        >
                            Ubah Password
                        </button>
                        <a
                            href="{{ route('profile.show') }}"
                            class="btn btn-secondary flex-grow-1 fw-semibold rounded-2 py-2 text-decoration-none"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Back Link -->
        <div class="mt-4 text-center">
            <a href="{{ route('profile.show') }}" class="text-decoration-none" style="color: #0066ff;">
                ← Kembali ke Profil
            </a>
        </div>
    </div>
</div>
@endsection
