@extends('template')
@section('title', 'Edit Profil')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-sm" 
         style="width: 500px; background-color: #0d1b2a; border: none; color: #e0e6ed;">
        <div class="card-body">

            <!-- Judul -->
            <h4 class="mb-4 fw-bold text-center" 
                style="
                    background: linear-gradient(to bottom, #1b263b, #0d1b2a);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;">
                Edit Profil
            </h4>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf

                <div class="mb-3">
                    <label class="fw-semibold">Nama</label>
                    <input type="text" 
                        name="name" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;"
                        value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Email</label>
                    <input type="email" 
                        name="email" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;"
                        value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">No Handphone</label>
                    <input type="text" 
                        name="nohp" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;"
                        value="{{ old('nohp', $user->member->nohp) }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Alamat</label>
                    <input type="text" 
                        name="address" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;"
                        value="{{ old('address', $user->member->address) }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Password Baru 
                        <small class="text-muted">(kosongkan jika tidak diubah)</small>
                    </label>
                    <input type="password" 
                        name="password" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;">
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" 
                        name="password_confirmation" 
                        class="form-control"
                        style="background-color: #1b263b; color: #e0e6ed; border: none;">
                </div>

                <div class="text-center mt-4">
                    <button type="submit" 
                        class="btn px-4"
                        style="
                            background: linear-gradient(to bottom, #1b263b, #0d1b2a); 
                            color: white; 
                            border: none;">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('profile') }}" 
                       class="btn btn-secondary px-4 ms-2">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
