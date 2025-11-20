@extends('admin.template')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-secondary">List Product</h4>
        <a href="{{ route('product-create') }}" class="btn btn-sm btn-outline-primary">+ Add New</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-secondary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Name Product</th>
                    <th scope="col">Price</th>
                    <th scope="col">Description</th>
                    <th scope="col">Image</th>
                    <th scope="col">Category</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($product as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-start">{{ $item->descriptions }}</td>
                    <td>
                        <img src="{{ asset('storage/image/'.$item->image) }}" alt="image" class="img-thumbnail" style="width: 75px; height: 75px; object-fit: cover;">
                    </td>
                    <td>{{ $item->category->name }}</td>
                    <td>
                        <a href="{{ route('product.edit', Crypt::encrypt($item->id)) }}" class="btn btn-sm btn-outline-primary mb-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('product.delete', Crypt::encrypt($item->id)) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin dihapus?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
