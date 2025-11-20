@extends('template')

@section('title', $store->name)

@section('content')
<div class="mb-4 d-flex align-items-start gap-4">
    {{-- Foto toko di kiri, lingkaran --}}
    @if($store->image)
        <div>
            <img src="{{ asset('stores/' . $store->image) }}" 
                 alt="{{ $store->name }}" 
                 class="rounded-circle" 
                 style="width:150px; height:150px; object-fit:cover;">
        </div>
    @endif

    {{-- Teks di kanan --}}
    <div>
        <h2>{{ $store->name }}</h2>
        <p class="mt-2">{{ $store->description }}</p>

        <div class="mt-2">
            @if($store->address)
                <p><i class="fa fa-map-marker-alt me-2"></i> {{ $store->address }}</p>
            @endif
            @if($store->contact)
                <p><i class="fa fa-phone me-2"></i> {{ $store->contact }}</p>
            @endif
        </div>
    </div>
</div>

<hr class="my-4">

<h3 class="mb-3">Produk dari {{ $store->name }}</h3>

<div class="row">
    @forelse ($store->products as $p)
        <div class="col-md-3 mb-4">
            <div class="card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                <img src="{{ asset('products/' . $p->image) }}" alt="{{ $p->name }}" class="card-img-top" style="height:180px; object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $p->name }}</h5>
                    <p class="card-text">Rp {{ number_format($p->price) }}</p>
                    <a href="/product/detail/{{ $p->id }}" class="btn btn-primary w-100">Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada produk di toko ini.</p>
    @endforelse
</div>
@endsection
