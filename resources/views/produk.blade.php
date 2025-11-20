@extends('template')

@section('title')
Produk
@endsection

@section('content')
<div class="py-4">
    <h3 class="text-center mb-4" style="color: #64b5f6;">Produk Kami</h3>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="nav flex-column nav-pills" role="tablist" aria-orientation="vertical">
                @foreach ($category as $key => $item)
                <button 
                    class="nav-link mb-2 text-white {{ $key == 0 ? 'active' : '' }}" 
                    id="v-pills-{{ $item->id }}-tab" 
                    data-bs-toggle="pill" 
                    data-bs-target="#cart{{ $item->id }}" 
                    type="button" 
                    role="tab" 
                    style="background: linear-gradient(to bottom, #1e3a8a, #0f172a); border: none;">
                    {{ $item->name }}
                </button>
                @endforeach
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                @foreach ($category as $key => $item)
                <div 
                    class="tab-pane fade {{ ($key == 0) ? 'show active' : '' }}" 
                    id="cart{{ $item->id }}" 
                    role="tabpanel" 
                    aria-labelledby="v-pills-{{ $item->id }}-tab">

                    <div class="row">
                        @forelse ($item->product as $product)
                        <div class="col-md-6 col-lg-4 mb-4 d-flex align-items-stretch">
                            <div class="card shadow-sm w-100" style="background-color: #0d1b2a; color: #e0e6ed;">
                                <img class="card-img-top" 
                                     src="{{ asset('storage/image/'.$product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text text-light">Rp. {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <a href="/cart/{{ Crypt::encrypt($product->id) }}" 
                                       class="btn text-white w-100 mt-2" 
                                       style="background: linear-gradient(to bottom, #1e3a8a, #0f172a);">
                                        Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-light">Produk belum tersedia di kategori ini.</p>
                        @endforelse
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
