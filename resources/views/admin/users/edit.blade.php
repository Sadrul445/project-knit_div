@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit User</h2>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3"><label>Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
        </div>

        <div class="mb-3"><label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control">
        </div>

        <div class="mb-3"><label>Password (optional)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3"><label>Brand</label>
            <select name="brand_id" class="form-control">
                @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" {{ $brand->id == $user->brand_id ? 'selected' : '' }}>
                    {{ $brand->brand_name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Role</label>
            <select name="role" class="form-control">
                @foreach ($roles as $role)
                <option value="{{ $role->name }}" {{ $user->roles->first()->name == $role->name ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
