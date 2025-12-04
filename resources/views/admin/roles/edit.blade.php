@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Role</h2>

    <form method="POST" action="{{ route('roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Role Name</label>
            <input type="text" name="name" value="{{ $role->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Update Permissions</label>
            @foreach ($permissions as $permission)
                <div>
                    <input type="checkbox" 
                        name="permissions[]" 
                        value="{{ $permission->name }}"
                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}>
                    {{ $permission->name }}
                </div>
            @endforeach
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
