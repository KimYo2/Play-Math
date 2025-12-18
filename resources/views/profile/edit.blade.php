@extends('layouts.app')

@section('title', 'Edit Profil - Play Math')

@section('content')
<div class="min-vh-100 py-4 py-md-5" style="background-color: #f8f9fa;">
    <div class="container-fluid" style="max-width: 600px;">
        <div class="mb-4 mb-md-5">
            <h1 class="fs-2 fw-bold mb-2" style="color: #212529;">Edit Profil</h1>
            <p style="color: #6c757d;">Perbarui informasi akun Anda</p>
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
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Name Field -->
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control rounded-2 @error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control rounded-2 @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3 pt-3">
                        <button
                            type="submit"
                            class="btn btn-primary flex-grow-1 fw-semibold rounded-2 py-2"
                        >
                            Simpan Perubahan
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

<style>
    .min-vh-100 {
        min-height: 100vh;
    }

    .rounded-2 {
        border-radius: 0.5rem;
    }

    .rounded-3 {
        border-radius: 1rem;
    }
</style>
@endsection
