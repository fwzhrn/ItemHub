@extends('admin.template')
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-column flex-md-row gap-3">
        <h4 class="fw-bold text-secondary m-0">List Categories</h4>
        <form action="{{ $route }}" method="post" class="d-flex gap-2 w-100 w-md-auto">
            @csrf
            <input type="text" name="name" id="name" class="form-control" placeholder="New Category" value="{{ $category->name ?? '' }}">
            <input type="submit" class="btn btn-outline-pink" value="Add">
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center shadow-sm">
            <thead class="text-white" style="background: linear-gradient(to bottom, #f8a5c2, #f78fb3);">
                <tr>
                    <th>No</th>
                    <th>Category Name</th>
                    <th>Total Product</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->product->count() }}</td>
                    <td>
                        <a href="{{ route('admin.category.edit', Crypt::encrypt($item->id)) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('admin.category.delete', Crypt::encrypt($item->id)) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin dihapus?')">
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
