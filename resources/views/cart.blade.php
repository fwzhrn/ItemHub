@extends('template')

@section('title')
    Keranjang Belanja - ItemHub
@endsection

@section('content')

<style>
    /* Heading */
    h2 {
        font-weight: 700;
        background: linear-gradient(to right, #64b5f6, #bbdefb);
        -webkit-background-clip: text;
        color: transparent;
    }

    /* Table Header */
    .table-blue thead {
        background: linear-gradient(to right, #1e3a8a, #3b82f6);
        color: #fff;
    }

    .table-blue tbody tr:hover {
        background-color: #e8f0fe !important;
    }

    .product-info h6 {
        font-weight: 600;
        color: #0d47a1;
    }

    /* Button Blue Gradient */
    .btn-blue {
        background: linear-gradient(to bottom, #64b5f6, #0d47a1);
        color: #fff;
        border: none;
        transition: 0.2s;
        font-weight: 600;
    }

    .btn-blue:hover {
        background: linear-gradient(to bottom, #90caf9, #0b3c91);
        color: #fff;
    }

    /* Outline Button */
    .btn-outline-blue {
        border: 2px solid #1d4ed8;
        color: #1d4ed8;
        font-weight: 600;
    }

    .btn-outline-blue:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .total-box h5 strong {
        color: #0d47a1;
    }
</style>

<div class="container py-5">
    <h2 class="mb-4">Keranjang Belanja</h2>
    <hr>

    <div class="table-responsive">
        <table class="table align-middle table-blue">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @php $total = 0; @endphp

                @foreach ($cart as $item)
                    @php
                        $subtotal = $item->qty * $item->product->price;
                        $total += $subtotal;
                    @endphp

                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/image/' . $item->product->image) }}"
                                    style="width: 100px; height: 100px; object-fit: cover;"
                                    class="me-3 rounded"
                                    alt="{{ $item->product->name }}" />

                                <div class="product-info">
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ $item->product->descriptions }}</small>
                                </div>
                            </div>
                        </td>

                        <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>

                        <td>
                            <input
                                type="number"
                                class="form-control"
                                value="{{ $item->qty }}"
                                min="1"
                                style="width: 80px;">
                        </td>

                        <td>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>

                        <td>
                            <a href="/cart/delete/{{ $item->id }}"
                                class="btn btn-sm btn-danger">
                                Hapus
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">

        <!-- Button Lanjut Belanja -->
        <a href="/" class="btn btn-outline-blue">Lanjut Belanja</a>

        <div class="total-box text-end">
            <h5>Total Pembayaran:
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </h5>

            <!-- Checkout Button -->
            <a href="/checkout" class="btn btn-blue mt-2">
                Checkout
            </a>
        </div>
    </div>
</div>

@endsection
