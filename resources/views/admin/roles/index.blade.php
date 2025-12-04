@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Roles</h2>
    <a class="btn btn-primary mb-3" href="{{ route('roles.create') }}">Add Role</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Permissions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roles as $role)
            <tr>
                <td>{{ $role->name }}</td>
                <td>{{ implode(', ', $role->permissions->pluck('name')->toArray()) }}</td>
                <td>
                    <a class="btn btn-warning btn-sm" href="{{ route('roles.edit', $role->id) }}">Edit</a>
                    <form method="POST" action="{{ route('roles.destroy', $role->id) }}" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
