@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Role</h2>

    <form method="POST" action="{{ route('roles.store') }}">
        @csrf

        <div class="mb-3">
            <label>Role Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Assign Permissions</label>
            @foreach ($permissions as $permission)
                <div>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                    {{ $permission->name }}
                </div>
            @endforeach
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
