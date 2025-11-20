@extends('admin.template')
@section('content')
<div class="container mt-4">
    <h3 class="fw-bold text-light">Dashboard Admin</h3>
    <hr class="border-light">

    <div class="row g-4">
        <!-- Card Produk -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100" style="background: linear-gradient(180deg, #1E3A8A, #3B82F6); color: #e6eef8;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold">Data Produk</h6>
                        <h3 class="fw-bold">{{ $product->count() }}</h3>
                    </div>
                    <i class="fa-solid fa-gift fa-2x"></i>
                </div>
            </div>
        </div>

        <!-- Card Member -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100" style="background: linear-gradient(180deg, #1E3A8A, #3B82F6); color: #e6eef8;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold">Data Member</h6>
                        <h3 class="fw-bold">{{ $member->count() }}</h3>
                    </div>
                    <i class="fa-solid fa-users fa-2x"></i>
                </div>
            </div>
        </div>

        <!-- Card Kategori -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100" style="background: linear-gradient(180deg, #1E3A8A, #3B82F6); color: #e6eef8;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold">Data Kategori</h6>
                        <h3 class="fw-bold">{{ $category->count() }}</h3>
                    </div>
                    <i class="fa-solid fa-filter fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
