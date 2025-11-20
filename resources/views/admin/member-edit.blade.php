@extends('admin.template')
@section('content')
    <div class="container mt-3">
        <h4>Edit Member</h4>
        <hr>
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Validate Invalid</strong>
                <ul>
                    @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.member.update', Crypt::encrypt($member->id)) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mt-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $member->name }}">
            </div>
            <div class="mt-3">
                <label for="address" class="form-label">Addres</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ $member->address}}">
            </div>
            <div class="mt-3">
                <label for="no_hp" class="form-label">Number Handohone</label>
                <input type="number" min="0" name="nohp" id="nohp" class="form-control" value="{{ $member->nohp }}">
            </div>
            <div class="mt-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" min="0" name="email" id="email" class="form-control" value="{{ $member->user->email }}">
            </div>
            {{-- <div class="mt-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" id="image" class="form-control">
                @if($member->image)
                    <img src="{{ asset('storage/' . $member->image) }}" alt="Current Image" class="img-thumbnail mt-2" width="120">
                @endif
            </div> --}}
            <div class="mt-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>
            <div class="mt-4">
                <input type="submit" class="btn btn-dark w-100" value="Save">
            </div>
        </form>
    </div>
@endsection