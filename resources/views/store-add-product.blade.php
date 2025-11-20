@extends('template')

@section('title', 'Tambah Produk')

@section('content')
<h2 class="mb-4">Tambah Produk di {{ $store->name }}</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif  

<form action="{{ route('stores.product.store', $store->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="descriptions" class="form-control" rows="4" required>{{ old('descriptions') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="categories_id" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('categories_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar Produk</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-brand mt-2">Tambah Produk</button>
</form>
@endsection
