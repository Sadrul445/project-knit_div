@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add User</h2>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="mb-3"><label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3"><label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3"><label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3"><label>Brand</label>
            <select name="brand_id" class="form-control">
                @foreach ($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Role</label>
            <select name="role" class="form-control">
                @foreach ($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
