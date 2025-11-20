@extends('template')

@section('title', 'Beranda - ItemHub')

@section('content')
<style>
    a {
        text-decoration: none;
        color: inherit;
    }
    a:hover {
        text-decoration: underline;
        color: #0d6efd;
    }

    .store-card {
        margin-bottom: 3rem;
        padding: 1rem;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .store-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .product-card {
        border-radius: 8px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .btn-buy {
        background-color: #0d6efd;
        color: white;
        transition: background-color 0.25s ease;
        border-radius: 8px;
    }
    .btn-buy:hover {
        background-color: #0b5ed7;
        color: #fff;
    }
</style>

{{-- Hero Carousel --}}
<div id="homeCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner rounded shadow-sm">
        <div class="carousel-item active">
            <img src="{{ asset('assets/images/ft.png') }}" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="Slide 1">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('assets/images/ft2.png') }}" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="Slide 2">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Berikutnya</span>
    </button>
</div>

{{-- Toko dan Produk --}}
@foreach($stores as $store)
    <div class="store-card">
        <div class="d-flex align-items-center mb-3">
            @if($store->image)
                <img src="{{ asset('stores/'.$store->image) }}" alt="{{ $store->name }}" class="rounded me-3" style="width:80px; height:80px; object-fit:cover;">
            @endif
            <div>
                <h5 class="mb-1">{{ $store->name }}</h5>
                @if($store->address)
                    <small class="text-muted"><i class="fa fa-map-marker-alt me-1"></i>{{ $store->address }}</small>
                @endif
            </div>
        </div>

        <div class="row g-3">
            @forelse($store->products as $p)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('product.detail', $p->id) }}">
                        <div class="card product-card h-100 shadow-sm">
                            <img src="{{ asset('products/'.$p->image) }}" class="card-img-top" style="height:180px; object-fit:cover;" alt="{{ $p->name }}">
                            <div class="card-body">
                                <h6 class="card-title">{{ $p->name }}</h6>
                                <p class="card-text fw-bold">Rp {{ number_format($p->price,0,',','.') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-muted ms-3">Belum ada produk</p>
            @endforelse
        </div>
    </div>
@endforeach

@endsection
