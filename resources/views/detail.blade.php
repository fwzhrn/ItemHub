@extends('template')
@section('title', 'Detail Produk')

@section('content')
<div class="container py-5">
    <div class="row g-4">

        {{-- PRODUCT IMAGE --}}
        <div class="col-md-5 d-flex justify-content-center align-items-center">
            <img 
                src="{{ asset('storage/image/' . $product->image) }}" 
                alt="{{ $product->name }}" 
                class="img-fluid rounded shadow"
                style="max-height: 400px; object-fit: cover;"
            >
        </div>

        {{-- PRODUCT INFO --}}
        <div class="col-md-7">

            <h3 class="mb-2 text-capitalize fw-bold" style="color: #4C77FF;">
                {{ $product->name }}
            </h3>

            <h2 class="mb-4 fw-bold">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </h2>

            <div class="mb-5">
                <h5 class="fw-semibold">Deskripsi Produk</h5>
                <p class="text-muted">
                    {{ $product->descriptions }}
                </p>
            </div>

            <div>
                <a href="/cart/{{ Crypt::encrypt($product->id) }}" 
                    class="btn px-4 py-2 text-white"
                    style="background-color: #4C77FF;">
                    <i class="fas fa-cart-plus me-2"></i> Masukkan Keranjang
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
