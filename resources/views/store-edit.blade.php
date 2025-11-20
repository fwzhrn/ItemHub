@extends('template')

@section('title', 'Edit Toko')

@section('content')
<h2 class="mb-4">Edit Toko</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('stores.update', $store->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Toko</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $store->name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $store->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control" rows="3">{{ old('address', $store->address) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Kontak</label>
        <input type="text" name="contact" class="form-control" value="{{ old('contact', $store->contact) }}">
    </div>

    {{-- Foto toko lama --}}
    @if($store->image)
        <div class="mb-3">
            <label class="form-label">Foto Toko Saat Ini</label>
            <div>
                <img src="{{ asset('stores/' . $store->image) }}" alt="{{ $store->name }}" class="img-thumbnail mb-2" style="max-width:200px;">
            </div>
        </div>
    @endif

    {{-- Upload foto baru --}}
    <div class="mb-3">
        <label class="form-label">Ganti Foto Toko</label>
        <input type="file" name="image" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
    </div>

    <button type="submit" class="btn btn-brand mt-2">Simpan Perubahan</button>
</form>
@endsection
