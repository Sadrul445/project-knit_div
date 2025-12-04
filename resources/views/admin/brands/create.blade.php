@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Brand</h2>

    <form method="POST" action="{{ route('brands.store') }}">
        @csrf
        <div class="mb-3">
            <label>Brand Name</label>
            <input type="text" name="brand_name" class="form-control">
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
