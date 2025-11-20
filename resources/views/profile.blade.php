@extends('template')
@section('title', 'Profil Saya')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-sm" style="width: 400px; background-color: #0d1b2a; border: none; color: #e0e6ed;">
        <div class="card-body text-center">
            
            <!-- Judul -->
            <h3 class="mb-4 fw-bold" style="
                background: linear-gradient(to bottom, #1b263b, #0d1b2a);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;">
                Profil Saya
            </h3>

            <!-- Isi Profil -->
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>No Handphone:</strong> {{ $user->member->nohp }}</p> 
            <p><strong>Alamat:</strong> {{ $user->member->address }}</p>
            <p><strong>Terdaftar sejak:</strong> {{ $user->created_at->format('d M Y') }}</p>

            <!-- Tombol -->
            <a href="{{ route('profile.edit') }}" 
               class="btn btn-sm mt-3" 
               style="
                    background: linear-gradient(to bottom, #1b263b, #0d1b2a);
                    color: white; 
                    border: none;">
                Edit Profil
            </a>
        </div>
    </div>
</div>
@endsection
