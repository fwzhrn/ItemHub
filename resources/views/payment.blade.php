@extends('template')

@section('title', 'Confirm Payment')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <form action="/payment/{{ Crypt::encrypt($invoice->no_invoice) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="card shadow-lg rounded-4 border-0"
                     style="background-color: #0d1b2a; color: #e0e6ed;">
                    <div class="card-body p-4">

                        <!-- Judul -->
                        <h4 class="fw-bold mb-1"
                            style="
                                background: linear-gradient(to bottom, #1b263b, #0d1b2a);
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;">
                            Payment Confirmation
                        </h4>
                        <p class="text-secondary mb-4">Secure and simple payment process.</p>

                        <!-- Detail Invoice -->
                        <div class="rounded p-3 mb-4" style="background-color: #1b263b;">
                            <div class="mb-3">
                                <strong>Invoice Date:</strong> {{ date('d-m-Y', strtotime($invoice->created_at)) }}<br>
                                <strong>Expired Date:</strong> {{ date('d-m-Y', strtotime($invoice->expired_date)) }}
                            </div>

                            <div class="table-responsive text-white">
                                <table class="table table-sm table-borderless text-white mb-0">
                                    <thead class="fw-semibold border-bottom border-secondary">
                                        <tr>
                                            <th>Item</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0; @endphp

                                        @foreach ($invoice->invoicedetail as $item)
                                            @php
                                                $subtotal = $item->qty * $item->price;
                                                $total += $subtotal;
                                            @endphp
                                            <tr>
                                                <td>{{ $item->product->name }}</td>
                                                <td class="text-center">{{ $item->qty }}</td>
                                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="border-top border-secondary fw-semibold">
                                        <tr>
                                            <td colspan="3" class="text-end">Total:</td>
                                            <td class="text-end text-success">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Upload -->
                        <div class="mb-3">
                            <label for="proof" class="form-label fw-semibold">Upload Proof of Payment</label>
                            <input type="file" 
                                   name="proof" 
                                   id="proof" 
                                   class="form-control"
                                   style="background-color: #1b263b; color: #e0e6ed; border: none;">
                        </div>

                        <!-- QR Code -->
                        <div class="text-center my-4">
                            <p class="fw-semibold mb-2">Scan QR Code to Pay</p>
                            <img src="{{ asset('assets/images/qt.jpg') }}" 
                                 class="img-fluid rounded shadow" 
                                 style="max-width: 200px;" 
                                 alt="QR Code">
                            <p class="text-secondary mt-2" style="font-size: 0.9rem;">
                                Scan menggunakan aplikasi e-wallet atau mobile banking
                            </p>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="#" 
                               class="btn w-50 me-2"
                               style="
                                   background-color: #1b263b; 
                                   color: #e0e6ed; 
                                   border: none;">
                                Cancel
                            </a>

                            <button type="submit" 
                                class="btn w-50"
                                style="
                                    background: linear-gradient(to bottom, #1b263b, #0d1b2a); 
                                    color: white; 
                                    border: none;">
                                Confirm Payment
                            </button>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
