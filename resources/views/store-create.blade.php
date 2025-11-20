@extends('template')

@section('title', 'Buat Toko')

@section('content')
<h2 class="mb-4">Buat Toko Baru</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('stores.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Toko</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat Toko</label>
        <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Kontak Toko</label>
        <input type="text" name="contact" class="form-control" value="{{ old('contact') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Foto Toko</label>
        <input type="file" name="image" class="form-control">
        <small class="text-muted">Opsional, bisa diupload nanti juga</small>
    </div>

    <button type="submit" class="btn btn-brand mt-2">Buat Toko</button>
</form>
@endsection
